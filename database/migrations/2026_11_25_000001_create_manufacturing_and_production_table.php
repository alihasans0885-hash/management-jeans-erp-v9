<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete(); // The Finished Good
            $table->string('bom_no')->unique(); // e.g. BOM-EANS-001
            $table->string('name');
            $table->string('version')->default('1.0');
            $table->decimal('batch_size', 15, 2)->default(1); // Standard batch production unit
            $table->decimal('labor_cost', 15, 2)->default(0);
            $table->decimal('overhead_cost', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('bom_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete(); // Raw Material or Packaging item
            $table->decimal('quantity', 15, 4); // Required quantity per batch
            $table->string('unit', 20)->default('Pcs');
            $table->decimal('wastage_percent', 5, 2)->default(0);
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('production_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('order_no')->unique(); // e.g. WO-202611-001
            $table->foreignId('bom_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete(); // Finished Good produced
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete(); // Destination FG Warehouse
            $table->foreignId('rm_warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete(); // Source RM Store
            $table->decimal('target_quantity', 15, 2);
            $table->decimal('produced_quantity', 15, 2)->default(0);
            $table->decimal('scrap_quantity', 15, 2)->default(0);
            $table->date('planned_start_date');
            $table->date('due_date')->nullable();
            $table->date('actual_start_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->string('status', 30)->default('planned'); // planned, material_issued, in_production, qc_pending, completed, cancelled
            $table->decimal('total_material_cost', 15, 2)->default(0);
            $table->decimal('total_labor_cost', 15, 2)->default(0);
            $table->decimal('total_overhead_cost', 15, 2)->default(0);
            $table->decimal('total_production_cost', 15, 2)->default(0);
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->foreignId('assigned_engineer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('production_material_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete(); // Raw material
            $table->decimal('required_quantity', 15, 4);
            $table->decimal('issued_quantity', 15, 4)->default(0);
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->string('status', 20)->default('pending'); // pending, issued
            $table->timestamp('issued_at')->nullable();
            $table->timestamps();
        });

        Schema::create('quality_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_order_id')->constrained()->cascadeOnDelete();
            $table->string('inspection_no')->unique();
            $table->decimal('inspected_quantity', 15, 2);
            $table->decimal('passed_quantity', 15, 2);
            $table->decimal('rejected_quantity', 15, 2)->default(0);
            $table->foreignId('inspector_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 20)->default('passed'); // passed, failed, conditional
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quality_inspections');
        Schema::dropIfExists('production_material_issues');
        Schema::dropIfExists('production_orders');
        Schema::dropIfExists('bom_items');
        Schema::dropIfExists('boms');
    }
};
