<?php

namespace App\Services;

use App\Models\Account;
use App\Models\Expense;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Models\Payment;
use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class AccountingService
{
    /**
     * Create balanced journal entry and update account balances.
     */
    public function recordJournalEntry(string $reference, string $description, array $items): JournalEntry
    {
        return DB::transaction(function () use ($reference, $description, $items) {
            $totalDebit = array_sum(array_column($items, 'debit'));
            $totalCredit = array_sum(array_column($items, 'credit'));

            // Format entry number
            $entryNo = 'JE-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $entry = JournalEntry::create([
                'entry_no' => $entryNo,
                'date' => now()->toDateString(),
                'reference' => $reference,
                'description' => $description,
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'created_by' => auth()->id(),
            ]);

            foreach ($items as $item) {
                JournalEntryItem::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $item['account_id'],
                    'debit' => $item['debit'] ?? 0,
                    'credit' => $item['credit'] ?? 0,
                    'description' => $item['description'] ?? null,
                ]);

                // Update account current balance
                $account = Account::find($item['account_id']);
                if ($account) {
                    $debit = (float) ($item['debit'] ?? 0);
                    $credit = (float) ($item['credit'] ?? 0);

                    // Assets & Expenses increase with debit, decrease with credit
                    if (in_array($account->type, ['asset', 'expense'])) {
                        $account->current_balance += ($debit - $credit);
                    } else {
                        // Liabilities, Equity, Income increase with credit, decrease with debit
                        $account->current_balance += ($credit - $debit);
                    }
                    $account->save();
                }
            }

            return $entry;
        });
    }

    /**
     * Automatic journal entry for a Sale.
     */
    public function recordSaleAccounting(Sale $sale): void
    {
        $cashOrBank = Account::where('subtype', $sale->payment_method)->first()
            ?? Account::where('subtype', 'cash')->first();
        $receivable = Account::where('subtype', 'accounts_receivable')->first();
        $revenue = Account::where('subtype', 'sales_revenue')->first();

        if (!$revenue) {
            return;
        }

        $items = [];
        if ($sale->paid_amount > 0 && $cashOrBank) {
            $items[] = [
                'account_id' => $cashOrBank->id,
                'debit' => $sale->paid_amount,
                'credit' => 0,
                'description' => "Payment received for invoice #{$sale->invoice_no}",
            ];
        }

        if ($sale->due_amount > 0 && $receivable) {
            $items[] = [
                'account_id' => $receivable->id,
                'debit' => $sale->due_amount,
                'credit' => 0,
                'description' => "Receivable from customer #{$sale->customer_id}",
            ];
        }

        $items[] = [
            'account_id' => $revenue->id,
            'debit' => 0,
            'credit' => $sale->total_amount,
            'description' => "Sales revenue for invoice #{$sale->invoice_no}",
        ];

        $this->recordJournalEntry(
            $sale->invoice_no,
            "Sales Invoice #{$sale->invoice_no}",
            $items
        );
    }

    /**
     * Automatic journal entry for a Purchase.
     */
    public function recordPurchaseAccounting(Purchase $purchase): void
    {
        $cashOrBank = Account::where('subtype', $purchase->payment_method)->first()
            ?? Account::where('subtype', 'cash')->first();
        $payable = Account::where('subtype', 'accounts_payable')->first();
        $inventoryAsset = Account::where('subtype', 'inventory')->first();

        if (!$inventoryAsset) {
            return;
        }

        $items = [];
        $items[] = [
            'account_id' => $inventoryAsset->id,
            'debit' => $purchase->total_amount,
            'credit' => 0,
            'description' => "Inventory addition from PO #{$purchase->purchase_no}",
        ];

        if ($purchase->paid_amount > 0 && $cashOrBank) {
            $items[] = [
                'account_id' => $cashOrBank->id,
                'debit' => 0,
                'credit' => $purchase->paid_amount,
                'description' => "Payment for purchase #{$purchase->purchase_no}",
            ];
        }

        if ($purchase->due_amount > 0 && $payable) {
            $items[] = [
                'account_id' => $payable->id,
                'debit' => 0,
                'credit' => $purchase->due_amount,
                'description' => "Accounts payable for supplier #{$purchase->supplier_id}",
            ];
        }

        $this->recordJournalEntry(
            $purchase->purchase_no,
            "Purchase Order #{$purchase->purchase_no}",
            $items
        );
    }
}
