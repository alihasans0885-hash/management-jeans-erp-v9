<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    public function index()
    {
        $accounts = Account::orderBy('code')->get();

        $bankAccounts = $accounts->whereIn('subtype', ['cash', 'bank', 'mfs']);
        $totalLiquidity = $bankAccounts->sum('current_balance');

        return view('accounts.index', compact('accounts', 'bankAccounts', 'totalLiquidity'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:accounts,code',
            'type' => 'required|in:asset,liability,equity,income,expense',
            'subtype' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'account_number' => 'nullable|string',
            'opening_balance' => 'required|numeric|min:0',
        ]);

        $bal = (float) $validated['opening_balance'];
        Account::create(array_merge($validated, [
            'current_balance' => $bal,
            'is_active' => true,
        ]));

        return back()->with('success', "Account {$validated['name']} registered.");
    }

    public function transfer(Request $request)
    {
        $validated = $request->validate([
            'from_account_id' => 'required|exists:accounts,id|different:to_account_id',
            'to_account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $from = Account::findOrFail($validated['from_account_id']);
            $to = Account::findOrFail($validated['to_account_id']);
            $amount = (float) $validated['amount'];

            $this->accountingService->recordJournalEntry(
                'TRF-' . date('Ymd') . '-' . rand(1000, 9999),
                "Internal transfer from {$from->name} to {$to->name}. " . ($validated['notes'] ?? ''),
                [
                    ['account_id' => $to->id, 'debit' => $amount, 'credit' => 0, 'description' => 'Transfer in'],
                    ['account_id' => $from->id, 'debit' => 0, 'credit' => $amount, 'description' => 'Transfer out'],
                ]
            );
        });

        return back()->with('success', 'Funds transferred successfully between accounts.');
    }
}
