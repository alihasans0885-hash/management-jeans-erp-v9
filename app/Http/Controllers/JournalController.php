<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Services\AccountingService;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function __construct(
        protected AccountingService $accountingService
    ) {}

    public function index(Request $request)
    {
        $journals = JournalEntry::with(['items.account', 'creator'])->latest('date')->paginate(15);
        $accounts = Account::where('is_active', true)->orderBy('code')->get();

        return view('journals.index', compact('journals', 'accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'reference' => 'nullable|string',
            'description' => 'required|string',
            'items' => 'required|array|min:2',
            'items.*.account_id' => 'required|exists:accounts,id',
            'items.*.debit' => 'nullable|numeric|min:0',
            'items.*.credit' => 'nullable|numeric|min:0',
            'items.*.description' => 'nullable|string',
        ]);

        $totalDebit = array_sum(array_column($validated['items'], 'debit'));
        $totalCredit = array_sum(array_column($validated['items'], 'credit'));

        if (abs($totalDebit - $totalCredit) > 0.01) {
            return back()->with('error', "Debits ($totalDebit) and Credits ($totalCredit) must balance exactly.")->withInput();
        }

        $this->accountingService->recordJournalEntry(
            $validated['reference'] ?? ('JE-' . date('Ymd')),
            $validated['description'],
            $validated['items']
        );

        return back()->with('success', 'Journal entry recorded successfully.');
    }
}
