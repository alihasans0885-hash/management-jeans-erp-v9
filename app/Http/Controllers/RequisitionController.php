<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRequest;
use App\Models\Product;
use App\Models\RequisitionItem;
use App\Models\StoreRequisition;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequisitionController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    public function index(Request $request)
    {
        $query = StoreRequisition::with(['requester', 'warehouse', 'items.product'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('requisition_no', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('purpose', 'like', "%{$search}%");
            });
        }

        $requisitions = $query->paginate(15)->withQueryString();

        $metrics = [
            'total_requisitions' => StoreRequisition::count(),
            'pending_approval' => StoreRequisition::whereIn('status', ['submitted', 'pending_approval'])->count(),
            'approved_for_issue' => StoreRequisition::where('status', 'approved')->count(),
            'issued_completed' => StoreRequisition::whereIn('status', ['issued', 'completed'])->count(),
        ];

        return view('requisitions.index', compact('requisitions', 'metrics'));
    }

    public function create()
    {
        $warehouses = Warehouse::where('is_active', true)->get();
        $products = Product::where('is_active', true)->with('inventories')->get();

        return view('requisitions.create', compact('warehouses', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department' => 'required|string|max:100',
            'warehouse_id' => 'required|exists:warehouses,id',
            'request_date' => 'required|date',
            'required_date' => 'nullable|date',
            'priority' => 'required|in:low,medium,high,urgent',
            'purpose' => 'nullable|string',
            'remarks' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.001',
            'items.*.unit' => 'required|string',
            'items.*.notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $reqNo = 'REQ-' . date('Ym') . '-' . strtoupper(substr(uniqid(), -4));

            $requisition = StoreRequisition::create([
                'requisition_no' => $reqNo,
                'department' => $validated['department'],
                'requester_id' => auth()->id(),
                'warehouse_id' => $validated['warehouse_id'],
                'request_date' => $validated['request_date'],
                'required_date' => $validated['required_date'] ?? null,
                'priority' => $validated['priority'],
                'purpose' => $validated['purpose'] ?? null,
                'status' => 'pending_approval',
                'remarks' => $validated['remarks'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                RequisitionItem::create([
                    'store_requisition_id' => $requisition->id,
                    'product_id' => $item['product_id'],
                    'requested_quantity' => $item['quantity'],
                    'approved_quantity' => $item['quantity'], // default proposed
                    'issued_quantity' => 0,
                    'unit' => $item['unit'],
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            // Centralized Approval Queue Integration
            ApprovalRequest::create([
                'approval_type' => 'requisition',
                'reference_id' => $requisition->id,
                'reference_no' => $requisition->requisition_no,
                'title' => "Store Requisition for {$requisition->department} ({$requisition->items()->count()} items)",
                'department' => $requisition->department,
                'requester_id' => auth()->id(),
                'priority' => $requisition->priority,
                'status' => 'pending',
                'amount' => 0,
            ]);

            return redirect()->route('requisitions.show', $requisition->id)
                ->with('success', "Store Requisition #{$requisition->requisition_no} submitted for approval.");
        });
    }

    public function show(StoreRequisition $requisition)
    {
        $requisition->load(['requester', 'approver', 'issuer', 'warehouse', 'items.product.inventories']);

        return view('requisitions.show', compact('requisition'));
    }

    public function approve(Request $request, StoreRequisition $requisition)
    {
        DB::transaction(function () use ($request, $requisition) {
            $approvedQtys = $request->input('approved_quantities', []);
            foreach ($requisition->items as $item) {
                if (isset($approvedQtys[$item->id]) && is_numeric($approvedQtys[$item->id])) {
                    $item->approved_quantity = max(0, (float) $approvedQtys[$item->id]);
                    $item->save();
                }
            }

            $requisition->status = 'approved';
            $requisition->approved_by = auth()->id();
            $requisition->approved_at = now();
            $requisition->save();

            ApprovalRequest::where('approval_type', 'requisition')
                ->where('reference_id', $requisition->id)
                ->update([
                    'status' => 'approved',
                    'approver_id' => auth()->id(),
                    'actioned_at' => now(),
                    'comments' => $request->comments ?? 'Approved by Department Head / Store Manager.',
                ]);
        });

        return back()->with('success', "Requisition #{$requisition->requisition_no} has been approved for store issue.");
    }

    public function reject(Request $request, StoreRequisition $requisition)
    {
        $requisition->status = 'rejected';
        $requisition->remarks = $request->input('reason') ?: $requisition->remarks;
        $requisition->save();

        ApprovalRequest::where('approval_type', 'requisition')
            ->where('reference_id', $requisition->id)
            ->update([
                'status' => 'rejected',
                'approver_id' => auth()->id(),
                'actioned_at' => now(),
                'comments' => $request->input('reason') ?? 'Rejected / Placed on hold.',
            ]);

        return back()->with('success', "Requisition #{$requisition->requisition_no} has been marked as rejected.");
    }

    public function issue(Request $request, StoreRequisition $requisition)
    {
        return DB::transaction(function () use ($request, $requisition) {
            $requisition->load(['items.product', 'warehouse']);
            $customQtys = $request->input('issue_quantities', []);
            $anyIssued = false;
            $allCompleted = true;

            foreach ($requisition->items as $item) {
                $target = (float) ($item->approved_quantity > 0 ? $item->approved_quantity : $item->requested_quantity);
                $remaining = max(0, $target - (float) $item->issued_quantity);

                $qtyToIssue = isset($customQtys[$item->id]) && is_numeric($customQtys[$item->id])
                    ? min($remaining, max(0, (float) $customQtys[$item->id]))
                    : $remaining;

                if ($qtyToIssue > 0) {
                    $this->inventoryService->adjustStock(
                        $item->product_id,
                        $requisition->warehouse_id,
                        -$qtyToIssue,
                        'store_requisition_issue',
                        $requisition->requisition_no,
                        "Issued to {$requisition->department} against #{$requisition->requisition_no}",
                        $item->product->cost_price
                    );

                    $item->issued_quantity = (float) $item->issued_quantity + $qtyToIssue;
                    $item->save();
                    $anyIssued = true;
                }

                if ((float) $item->issued_quantity < $target) {
                    $allCompleted = false;
                }
            }

            if (! $anyIssued) {
                return back()->with('error', 'Please enter a valid quantity greater than 0 to issue.');
            }

            $requisition->status = $allCompleted ? 'issued' : 'partially_issued';
            $requisition->issued_by = auth()->id();
            $requisition->issued_at = now();
            $requisition->save();

            $msg = $allCompleted
                ? "All materials issued to {$requisition->department} and inventory stock deducted."
                : "Partial materials issued to {$requisition->department}. Remaining balance stays pending.";

            return back()->with('success', $msg);
        });
    }

    public function slip(StoreRequisition $requisition)
    {
        $requisition->load(['requester', 'approver', 'issuer', 'warehouse', 'items.product']);
        return view('requisitions.slip', compact('requisition'));
    }
}
