<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Branch;
use App\Models\Expense;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    public function index()
    {
        $expenses = Expense::with(['account', 'branch', 'user'])->latest('date')->paginate(15);
        $accounts = Account::whereIn('subtype', ['cash', 'bank', 'mfs'])->get();
        $branches = Branch::all();
        $totalExpenses = Expense::sum('amount');

        return view('expenses.index', compact('expenses', 'accounts', 'branches', 'totalExpenses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'expense_category' => 'required|string',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'account_id' => 'required|exists:accounts,id',
            'branch_id' => 'nullable|exists:branches,id',
            'payment_method' => 'required|string',
            'description' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $account = Account::findOrFail($validated['account_id']);
            $amount = (float) $validated['amount'];

            $expense = Expense::create(array_merge($validated, [
                'user_id' => auth()->id(),
                'status' => 'approved',
                'reference_no' => 'EXP-' . date('Ymd') . '-' . rand(1000, 9999),
            ]));

            // Balanced Double-Entry Journal Entry (automatically credits account and debits operating expenses)
            $operatingExpenseAcc = Account::where('subtype', 'operating_expense')->first() ?? $account;

            $this->accountingService->recordJournalEntry(
                $expense->reference_no,
                "Expense: {$expense->title} ({$expense->expense_category})",
                [
                    ['account_id' => $operatingExpenseAcc->id, 'debit' => $amount, 'credit' => 0, 'description' => $expense->title],
                    ['account_id' => $account->id, 'debit' => 0, 'credit' => $amount, 'description' => "Paid via {$account->name}"],
                ]
            );
        });

        return back()->with('success', 'Daily expense recorded and ledger adjusted.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return back()->with('success', 'Expense record deleted.');
    }
}
