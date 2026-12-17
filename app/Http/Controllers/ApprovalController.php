<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRequest;
use App\Models\Purchase;
use App\Models\StoreRequisition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    public function index(Request $request)
    {
        $query = ApprovalRequest::with(['requester', 'approver'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('approval_type', $request->type);
        }

        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('reference_no', 'like', "%{$s}%")
                    ->orWhere('title', 'like', "%{$s}%")
                    ->orWhere('department', 'like', "%{$s}%");
            });
        }

        $requests = $query->paginate(15)->withQueryString();

        $metrics = [
            'total_pending' => ApprovalRequest::where('status', 'pending')->count(),
            'approved_today' => ApprovalRequest::where('status', 'approved')->whereDate('actioned_at', today())->count(),
            'total_rejected' => ApprovalRequest::whereIn('status', ['rejected', 'revision_requested'])->count(),
            'total_all' => ApprovalRequest::count(),
        ];

        return view('approvals.index', compact('requests', 'metrics'));
    }

    public function action(Request $request, ApprovalRequest $approval)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,reject,revision',
            'comments' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($approval, $validated) {
            $newStatus = match ($validated['action']) {
                'approve' => 'approved',
                'reject' => 'rejected',
                'revision' => 'revision_requested',
            };

            $approval->status = $newStatus;
            $approval->approver_id = auth()->id();
            $approval->actioned_at = now();
            $approval->comments = $validated['comments'] ?? null;
            $approval->save();

            // Sync back to underlying module
            if ($approval->approval_type === 'requisition') {
                $req = StoreRequisition::find($approval->reference_id);
                if ($req) {
                    $req->status = $newStatus;
                    if ($newStatus === 'approved') {
                        $req->approved_by = auth()->id();
                        $req->approved_at = now();
                    }
                    $req->save();
                }
            } elseif ($approval->approval_type === 'purchase_order') {
                $po = Purchase::find($approval->reference_id);
                if ($po && $newStatus === 'approved') {
                    $po->status = 'ordered';
                    $po->save();
                }
            }

            return back()->with('success', "Approval Request #{$approval->reference_no} marked as {$newStatus}.");
        });
    }
}
