<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\ProductionOrder;
use App\Models\ProductionOrderItem;
use App\Models\StoreRequisition;
use App\Models\RequisitionItem;
use App\Models\ApprovalRequest;
use App\Models\DeliveryChallan;
use App\Models\DeliveryChallanItem;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\ReturnOrder;
use App\Models\ReturnOrderItem;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\FabricRoll;
use App\Models\Box;
use App\Models\BoxItem;

class CleanupDemoData extends Command
{
    protected $signature = 'erp:clean-demo {--all-items : Also remove demo/seeded items}';
    protected $description = 'Safely clean all demo transaction data, demo purchases, demo requisitions, demo production orders, and reset demo stock to 0.';

    public function handle(): int
    {
        $this->info("================================================================================");
        $this->info("                 ENTERPRISE ERP DEMO DATA CLEANUP WIZARD                        ");
        $this->info("================================================================================");

        DB::beginTransaction();

        try {
            // 1. Clean Sales & Quotations Demo Transactions
            $salesCount = Sale::count();
            SaleItem::truncate();
            Sale::truncate();
            $this->line("  ✓ Cleared <comment>{$salesCount}</comment> demo Sales transactions.");

            $quotationsCount = Quotation::count();
            QuotationItem::truncate();
            Quotation::truncate();
            $this->line("  ✓ Cleared <comment>{$quotationsCount}</comment> demo Quotations.");

            $returnsCount = ReturnOrder::count();
            ReturnOrderItem::truncate();
            ReturnOrder::truncate();
            $this->line("  ✓ Cleared <comment>{$returnsCount}</comment> demo Sales Returns.");

            $challansCount = DeliveryChallan::count();
            DeliveryChallanItem::truncate();
            DeliveryChallan::truncate();
            $this->line("  ✓ Cleared <comment>{$challansCount}</comment> demo Delivery Challans.");

            // 2. Clean Purchases & Procurement Demo Records
            $purchasesCount = Purchase::count();
            PurchaseItem::truncate();
            Purchase::truncate();
            $this->line("  ✓ Cleared <comment>{$purchasesCount}</comment> demo Purchase Orders.");

            // 3. Clean Store Requisitions & Approvals
            $requisitionsCount = StoreRequisition::count();
            RequisitionItem::truncate();
            StoreRequisition::truncate();
            $this->line("  ✓ Cleared <comment>{$requisitionsCount}</comment> demo Store Requisitions.");

            $approvalsCount = ApprovalRequest::count();
            ApprovalRequest::truncate();
            $this->line("  ✓ Cleared <comment>{$approvalsCount}</comment> demo Central Approval Requests.");

            // 4. Clean Production Orders & Manufacturing Runs
            $productionCount = ProductionOrder::count();
            if (class_exists(\App\Models\ProductionMaterialIssue::class)) {
                \App\Models\ProductionMaterialIssue::truncate();
            }
            if (class_exists(\App\Models\QualityInspection::class)) {
                \App\Models\QualityInspection::truncate();
            }
            ProductionOrder::truncate();
            $this->line("  ✓ Cleared <comment>{$productionCount}</comment> demo Production Work Orders.");

            // 5. Clean Payments, Expenses & Journal Vouchers
            $paymentsCount = Payment::count();
            Payment::truncate();
            $this->line("  ✓ Cleared <comment>{$paymentsCount}</comment> demo Payment Vouchers.");

            $expensesCount = Expense::count();
            Expense::truncate();
            $this->line("  ✓ Cleared <comment>{$expensesCount}</comment> demo Operating Expenses.");

            if (class_exists(\App\Models\JournalEntryItem::class)) {
                \App\Models\JournalEntryItem::truncate();
            }
            if (class_exists(\App\Models\JournalEntry::class)) {
                \App\Models\JournalEntry::truncate();
            }

            // 6. Reset Inventory Stocks and Ledger Transactions to Clean Zero
            $transCount = InventoryTransaction::count();
            InventoryTransaction::truncate();
            $this->line("  ✓ Cleared <comment>{$transCount}</comment> demo Inventory Stock Ledger Transactions.");

            // Reset all physical inventory quantities to 0
            Inventory::query()->update(['quantity' => 0]);
            $this->line("  ✓ Reset all physical stock balances across all warehouses to <info>0.00</info>.");

            // Reset Fabric Roll remaining lengths if any
            FabricRoll::query()->update(['remaining_length' => 0]);

            // Optional: If user wants all demo products wiped
            if ($this->option('all-items')) {
                $prodCount = \App\Models\Product::count();
                \App\Models\Product::truncate();
                $this->line("  ✓ Cleared all catalog products ({$prodCount} items).");
            }

            DB::commit();

            $this->info("\n================================================================================");
            $this->info("   SUCCESS: All demo transactions, purchases, orders & stock cleaned cleanly!   ");
            $this->info("   The dashboard will now display clean real zero-state metrics.               ");
            $this->info("================================================================================\n");

            return 0;
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error("Cleanup failed: " . $e->getMessage());
            return 1;
        }
    }
}
