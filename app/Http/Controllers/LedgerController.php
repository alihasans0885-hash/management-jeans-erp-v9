<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Organization;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Http\Request;

class LedgerController extends Controller
{
    public function customer(Customer $customer, Request $request)
    {
        $org = Organization::first();
        $cur = $org?->currency_symbol ?? '৳';
        $from = $request->query('from');
        $to = $request->query('to');

        $sales = Sale::where('customer_id', $customer->id)
            ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        $entries = [];
        $running = 0.0;
        $totalDebit = 0.0;
        $totalCredit = 0.0;

        foreach ($sales as $s) {
            $debit = (float) $s->total_amount;
            $credit = (float) $s->paid_amount;
            $running += ($debit - $credit);
            $totalDebit += $debit;
            $totalCredit += $credit;

            $entries[] = [
                'date' => (string) $s->date,
                'ref' => $s->invoice_no,
                'description' => 'Sales Invoice (' . ucfirst((string) $s->payment_status) . ')',
                'debit' => $debit,
                'credit' => $credit,
                'balance' => $running,
                'url' => route('sales.show', $s),
            ];
        }

        return view('ledgers.show', [
            'partyType' => 'Buyer / Customer',
            'partyName' => $customer->name,
            'partyMeta' => array_filter([$customer->company_name, $customer->phone, $customer->email, $customer->address]),
            'backUrl' => route('customers.show', $customer),
            'entries' => $entries,
            'totalDebit' => $totalDebit,
            'totalCredit' => $totalCredit,
            'closingBalance' => (float) ($customer->current_balance ?? $running),
            'from' => $from,
            'to' => $to,
            'cur' => $cur,
            'org' => $org,
        ]);
    }

    public function supplier(Supplier $supplier, Request $request)
    {
        $org = Organization::first();
        $cur = $org?->currency_symbol ?? '৳';
        $from = $request->query('from');
        $to = $request->query('to');

        $purchases = Purchase::where('supplier_id', $supplier->id)
            ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        $entries = [];
        $running = 0.0;
        $totalDebit = 0.0;
        $totalCredit = 0.0;

        foreach ($purchases as $p) {
            $billed = (float) $p->total_amount;
            $paid = (float) $p->paid_amount;
            $running += ($billed - $paid);
            $totalDebit += $billed;
            $totalCredit += $paid;

            $entries[] = [
                'date' => (string) $p->date,
                'ref' => $p->purchase_no,
                'description' => 'Purchase Order (' . ucfirst((string) $p->status) . ')',
                'debit' => $billed,
                'credit' => $paid,
                'balance' => $running,
                'url' => route('purchases.show', $p),
            ];
        }

        return view('ledgers.show', [
            'partyType' => 'Supplier / Vendor',
            'partyName' => $supplier->name,
            'partyMeta' => array_filter([$supplier->company_name, $supplier->phone, $supplier->email, $supplier->address]),
            'backUrl' => route('suppliers.show', $supplier),
            'entries' => $entries,
            'totalDebit' => $totalDebit,
            'totalCredit' => $totalCredit,
            'closingBalance' => (float) ($supplier->current_balance ?? $running),
            'from' => $from,
            'to' => $to,
            'cur' => $cur,
            'org' => $org,
        ]);
    }
}
