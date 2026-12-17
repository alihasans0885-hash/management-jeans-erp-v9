<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Machinery & Plant Equipment Register
        Schema::create('machines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('machine_code')->unique(); // e.g. MCH-CNC-001
            $table->string('name');
            $table->string('model')->nullable();
            $table->string('serial_no')->nullable()->index();
            $table->string('department', 60)->default('Production Floor');
            $table->string('location', 100)->nullable(); // Line 1, Bay 4
            $table->date('installation_date')->nullable();
            $table->date('last_maintenance_date')->nullable();
            $table->date('next_maintenance_due')->nullable();
            $table->string('status', 30)->default('operational'); // operational, under_maintenance, breakdown, decommissioned
            $table->string('criticality', 20)->default('medium'); // low, medium, high, critical
            $table->text('specifications')->nullable();
            $table->timestamps();
        });

        // 2. Machine Maintenance & Breakdown Logs
        Schema::create('maintenance_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machine_id')->constrained('machines')->cascadeOnDelete();
            $table->string('log_no')->unique(); // e.g. MNT-202611-001
            $table->string('maintenance_type', 30)->default('preventive'); // preventive, breakdown, corrective
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('spare_product_id')->nullable()->constrained('products')->nullOnDelete(); // inventory linked spare
            $table->decimal('spare_quantity', 15, 2)->default(0);
            $table->decimal('spare_cost', 15, 2)->default(0);
            $table->decimal('labor_cost', 15, 2)->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->string('status', 30)->default('reported'); // reported, in_progress, completed, cancelled
            $table->date('scheduled_date')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('action_taken')->nullable();
            $table->timestamps();
        });

        // 3. IT Asset Management Register
        Schema::create('it_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('asset_tag')->unique(); // e.g. IT-LTP-0042
            $table->string('name');
            $table->string('category', 40); // laptop, desktop, server, monitor, printer, networking, cctv, ups, license
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable()->index();
            $table->string('barcode')->nullable()->index();
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('department', 60)->nullable();
            $table->string('location', 100)->nullable();
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_cost', 15, 2)->default(0);
            $table->date('warranty_expiry')->nullable();
            $table->string('status', 30)->default('in_use'); // in_use, in_stock, repair, retired
            $table->text('specifications')->nullable(); // CPU, RAM, OS, Storage
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('it_assets');
        Schema::dropIfExists('maintenance_logs');
        Schema::dropIfExists('machines');
    }
};
