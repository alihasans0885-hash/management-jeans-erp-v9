<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $indexes = [
            'products' => ['name', 'sku', 'barcode', 'category_id', 'is_active'],
            'inventories' => ['product_id', 'warehouse_id'],
            'inventory_transactions' => ['product_id', 'warehouse_id', 'created_at'],
            'sales' => ['date', 'payment_status', 'customer_id'],
            'purchases' => ['date', 'status', 'payment_status', 'supplier_id'],
            'production_orders' => ['status', 'created_at', 'product_id'],
            'store_requisitions' => ['status', 'department', 'request_date'],
            'activity_logs' => ['created_at', 'module', 'user_id'],
            'expenses' => ['date', 'expense_category'],
        ];

        foreach ($indexes as $tableName => $cols) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }
            foreach ($cols as $col) {
                if (! Schema::hasColumn($tableName, $col)) {
                    continue;
                }
                $idxName = "idx_{$tableName}_{$col}";
                if (Schema::hasIndex($tableName, $idxName) || Schema::hasIndex($tableName, [$col])) {
                    continue;
                }
                try {
                    Schema::table($tableName, function (Blueprint $table) use ($col, $idxName) {
                        $table->index($col, $idxName);
                    });
                } catch (\Throwable) {
                    // Ignore if an equivalent index already exists
                }
            }
        }
    }

    public function down(): void
    {
        // Non-destructive performance indexes
    }
};
