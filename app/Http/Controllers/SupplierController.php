<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::withCount('purchases')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->paginate(15)->withQueryString();

        $metrics = [
            'total_suppliers' => Supplier::count(),
            'total_payables' => Supplier::sum('current_balance'),
        ];

        return view('suppliers.index', compact('suppliers', 'metrics'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'tax_id' => 'nullable|string',
            'opening_balance' => 'nullable|numeric|min:0',
        ]);

        $openingBal = (float) ($validated['opening_balance'] ?? 0);
        $supplier = Supplier::create(array_merge($validated, [
            'current_balance' => $openingBal,
            'status' => 'active',
        ]));

        return redirect()->route('suppliers.index')
            ->with('success', "Vendor {$supplier->name} onboarded successfully.");
    }

    public function show(Supplier $supplier)
    {
        $supplier->load(['purchases' => fn($q) => $q->latest()->limit(10), 'payments' => fn($q) => $q->latest()->limit(10)]);
        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'tax_id' => 'nullable|string',
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.show', $supplier->id)
            ->with('success', "Vendor {$supplier->name} profile updated.");
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index')
            ->with('success', 'Vendor record archived.');
    }

    public function paySupplier(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string',
            'payment_date' => 'required|date',
            'transaction_reference' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $supplier) {
            $amount = (float) $validated['amount'];

            Payment::create([
                'payment_no' => 'PAY-VEND-' . date('Ymd') . '-' . rand(1000, 9999),
                'payment_type' => 'supplier_due',
                'payable_type' => Supplier::class,
                'payable_id' => $supplier->id,
                'supplier_id' => $supplier->id,
                'amount' => $amount,
                'payment_method' => $validated['payment_method'],
                'transaction_reference' => $validated['transaction_reference'],
                'payment_date' => $validated['payment_date'],
                'notes' => $validated['notes'],
                'user_id' => auth()->id(),
            ]);

            $supplier->current_balance = max(0, $supplier->current_balance - $amount);
            $supplier->save();
        });

        return back()->with('success', 'Supplier payment logged and accounts payable reduced.');
    }
}
