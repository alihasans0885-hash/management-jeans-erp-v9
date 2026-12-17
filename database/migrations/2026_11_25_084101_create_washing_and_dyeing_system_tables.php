<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Wash Processes Master
        Schema::create('wash_processes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('category', 50)->default('wet_process'); // wet_process, dry_process, special_finish
            $table->text('description')->nullable();
            $table->decimal('standard_duration_minutes', 8, 2)->default(30);
            $table->decimal('standard_temp_celsius', 8, 2)->default(40);
            $table->decimal('standard_ph', 4, 2)->nullable();
            $table->decimal('standard_liquor_ratio', 8, 2)->default(10); // e.g. 1:10
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Dyeing Processes Master
        Schema::create('dye_processes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('dye_class', 50)->default('reactive'); // reactive, direct, indigo, pigment, sulphur, vat
            $table->text('description')->nullable();
            $table->decimal('standard_duration_minutes', 8, 2)->default(60);
            $table->decimal('standard_temp_celsius', 8, 2)->default(60);
            $table->decimal('standard_ph', 4, 2)->nullable();
            $table->decimal('standard_liquor_ratio', 8, 2)->default(8);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // 3. Color & Shade Master
        Schema::create('color_master', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('hex_code', 10)->nullable();
            $table->string('pantone_ref', 50)->nullable();
            $table->string('buyer', 100)->nullable();
            $table->string('season', 50)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('shade_master', function (Blueprint $table) {
            $table->id();
            $table->foreignId('color_id')->constrained('color_master')->cascadeOnDelete();
            $table->string('shade_name');
            $table->string('shade_code')->unique();
            $table->string('lab_dip_no', 100)->nullable();
            $table->string('buyer', 100)->nullable();
            $table->string('style_ref', 100)->nullable();
            $table->string('dye_type', 50)->nullable();
            $table->string('approval_status', 30)->default('approved'); // approved, pending, rejected
            $table->string('approved_by', 100)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // 4. Wash Recipes & Recipe Steps
        Schema::create('wash_recipes', function (Blueprint $table) {
            $table->id();
            $table->string('recipe_name');
            $table->string('recipe_code')->unique();
            $table->foreignId('wash_process_id')->nullable()->constrained('wash_processes')->nullOnDelete();
            $table->string('wash_type', 100);
            $table->string('buyer', 100)->nullable();
            $table->string('style', 100)->nullable();
            $table->string('garment_type', 100)->default('Denim Pants');
            $table->decimal('standard_batch_weight_kg', 10, 2)->default(100);
            $table->decimal('water_ratio', 8, 2)->default(10); // 1:10
            $table->foreignId('machine_id')->nullable()->constrained('machines')->nullOnDelete();
            $table->integer('version')->default(1);
            $table->string('status', 30)->default('approved'); // draft, pending_approval, approved, archived
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('technical_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('wash_recipe_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wash_recipe_id')->constrained('wash_recipes')->cascadeOnDelete();
            $table->integer('step_number');
            $table->string('step_name'); // e.g. Desizing, Bio-Polishing, Bleaching, Neutralization, Softener
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete(); // Chemical/Dye product from Item Master
            $table->decimal('chemical_dose_gl', 10, 4)->default(0); // Dose in g/L or % on weight of goods (owg)
            $table->string('dose_type', 20)->default('g_l'); // g_l, owg_percent, fixed_kg
            $table->decimal('water_volume_liters', 10, 2)->default(500);
            $table->decimal('temperature_celsius', 8, 2)->default(40);
            $table->decimal('duration_minutes', 8, 2)->default(20);
            $table->decimal('ph_level', 4, 2)->nullable();
            $table->integer('drum_rpm')->nullable()->default(28);
            $table->text('process_notes')->nullable();
            $table->timestamps();
        });

        // 5. Dyeing Recipes & Steps
        Schema::create('dye_recipes', function (Blueprint $table) {
            $table->id();
            $table->string('recipe_name');
            $table->string('recipe_code')->unique();
            $table->foreignId('dye_process_id')->nullable()->constrained('dye_processes')->nullOnDelete();
            $table->foreignId('color_id')->nullable()->constrained('color_master')->nullOnDelete();
            $table->foreignId('shade_id')->nullable()->constrained('shade_master')->nullOnDelete();
            $table->string('buyer', 100)->nullable();
            $table->string('style', 100)->nullable();
            $table->decimal('standard_batch_weight_kg', 10, 2)->default(100);
            $table->decimal('liquor_ratio', 8, 2)->default(8);
            $table->foreignId('machine_id')->nullable()->constrained('machines')->nullOnDelete();
            $table->integer('version')->default(1);
            $table->string('status', 30)->default('approved');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('technical_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('dye_recipe_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dye_recipe_id')->constrained('dye_recipes')->cascadeOnDelete();
            $table->integer('step_number');
            $table->string('step_name'); // Scouring, Dye Exhaustion, Salt Addition, Soda Fixation, Soaping, Wash-off
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->decimal('chemical_dose_gl', 10, 4)->default(0);
            $table->string('dose_type', 20)->default('owg_percent');
            $table->decimal('water_volume_liters', 10, 2)->default(500);
            $table->decimal('temperature_celsius', 8, 2)->default(60);
            $table->decimal('duration_minutes', 8, 2)->default(30);
            $table->decimal('ph_level', 4, 2)->nullable();
            $table->text('process_notes')->nullable();
            $table->timestamps();
        });

        // 6. Washing Production Orders
        Schema::create('wash_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_no')->unique();
            $table->foreignId('production_order_id')->nullable()->constrained('production_orders')->nullOnDelete();
            $table->string('style', 100)->nullable();
            $table->string('buyer', 100)->nullable();
            $table->string('batch_no', 100);
            $table->foreignId('wash_recipe_id')->nullable()->constrained('wash_recipes')->nullOnDelete();
            $table->foreignId('machine_id')->nullable()->constrained('machines')->nullOnDelete();
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->decimal('garment_quantity', 12, 2)->default(0);
            $table->decimal('garment_weight_kg', 12, 2)->default(0);
            $table->date('planned_date');
            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time')->nullable();
            $table->foreignId('operator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 30)->default('planned'); // planned, in_progress, completed, qc_pending, qc_passed, qc_failed, rewash, cancelled
            $table->decimal('total_chemical_cost', 15, 2)->default(0);
            $table->decimal('total_utility_cost', 15, 2)->default(0);
            $table->decimal('cost_per_garment', 10, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // 7. Dyeing Production Orders
        Schema::create('dye_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_no')->unique();
            $table->foreignId('production_order_id')->nullable()->constrained('production_orders')->nullOnDelete();
            $table->string('style', 100)->nullable();
            $table->string('buyer', 100)->nullable();
            $table->string('batch_no', 100);
            $table->foreignId('dye_recipe_id')->nullable()->constrained('dye_recipes')->nullOnDelete();
            $table->foreignId('color_id')->nullable()->constrained('color_master')->nullOnDelete();
            $table->foreignId('shade_id')->nullable()->constrained('shade_master')->nullOnDelete();
            $table->foreignId('machine_id')->nullable()->constrained('machines')->nullOnDelete();
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->decimal('garment_quantity', 12, 2)->default(0);
            $table->decimal('garment_weight_kg', 12, 2)->default(0);
            $table->date('planned_date');
            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time')->nullable();
            $table->foreignId('operator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 30)->default('planned'); // planned, in_progress, completed, shade_pending, qc_passed, qc_failed, redye, cancelled
            $table->decimal('total_dye_cost', 15, 2)->default(0);
            $table->decimal('total_utility_cost', 15, 2)->default(0);
            $table->decimal('cost_per_garment', 10, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // 8. Washing & Dyeing Material Consumptions (Linked directly to central inventory)
        Schema::create('wash_dye_consumptions', function (Blueprint $table) {
            $table->id();
            $table->string('module_type', 20); // wash, dye
            $table->foreignId('wash_order_id')->nullable()->constrained('wash_orders')->cascadeOnDelete();
            $table->foreignId('dye_order_id')->nullable()->constrained('dye_orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete(); // Central Item Master Chemical/Dye
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->decimal('planned_quantity', 12, 4)->default(0);
            $table->decimal('issued_quantity', 12, 4)->default(0);
            $table->decimal('consumed_quantity', 12, 4)->default(0);
            $table->decimal('returned_quantity', 12, 4)->default(0);
            $table->decimal('unit_cost', 12, 4)->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->string('batch_lot_no', 100)->nullable();
            $table->string('status', 30)->default('reserved'); // reserved, issued, consumed, returned
            $table->timestamps();
        });

        // 9. Wash & Dye Quality Control (QC & Shade Approval)
        Schema::create('wash_dye_qcs', function (Blueprint $table) {
            $table->id();
            $table->string('module_type', 20); // wash, dye
            $table->foreignId('wash_order_id')->nullable()->constrained('wash_orders')->cascadeOnDelete();
            $table->foreignId('dye_order_id')->nullable()->constrained('dye_orders')->cascadeOnDelete();
            $table->foreignId('inspector_id')->constrained('users')->cascadeOnDelete();
            $table->date('inspection_date');
            $table->decimal('inspected_quantity', 12, 2)->default(0);
            $table->decimal('passed_quantity', 12, 2)->default(0);
            $table->decimal('rejected_quantity', 12, 2)->default(0);
            $table->decimal('rewash_redye_quantity', 12, 2)->default(0);
            $table->string('shade_match_rating', 50)->nullable(); // A Grade (Pass), B Grade (Commercial), C Grade (Off-shade)
            $table->string('hand_feel_rating', 50)->nullable(); // Soft, Stiff, Normal
            $table->decimal('shrinkage_warp_percent', 5, 2)->nullable();
            $table->decimal('shrinkage_weft_percent', 5, 2)->nullable();
            $table->string('status', 30)->default('passed'); // passed, failed, rewash, redye
            $table->text('defect_description')->nullable();
            $table->text('action_taken')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wash_dye_qcs');
        Schema::dropIfExists('wash_dye_consumptions');
        Schema::dropIfExists('dye_orders');
        Schema::dropIfExists('wash_orders');
        Schema::dropIfExists('dye_recipe_steps');
        Schema::dropIfExists('dye_recipes');
        Schema::dropIfExists('wash_recipe_steps');
        Schema::dropIfExists('wash_recipes');
        Schema::dropIfExists('shade_master');
        Schema::dropIfExists('color_master');
        Schema::dropIfExists('dye_processes');
        Schema::dropIfExists('wash_processes');
    }
};
