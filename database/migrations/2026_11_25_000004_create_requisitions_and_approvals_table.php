<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Store & Department Requisitions
        Schema::create('store_requisitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('requisition_no')->unique(); // e.g. REQ-202611-0041
            $table->string('department', 60); // Production, Maintenance, Electrical, Packaging, etc.
            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete(); // Source store
            $table->date('request_date');
            $table->date('required_date')->nullable();
            $table->string('priority', 20)->default('medium'); // low, medium, high, urgent
            $table->string('purpose', 255)->nullable();
            $table->string('status', 30)->default('submitted'); // draft, submitted, pending_approval, approved, issued, rejected, completed
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('issued_at')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        // 2. Requisition Line Items
        Schema::create('requisition_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_requisition_id')->constrained('store_requisitions')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->decimal('requested_quantity', 15, 3);
            $table->decimal('approved_quantity', 15, 3)->default(0);
            $table->decimal('issued_quantity', 15, 3)->default(0);
            $table->string('unit', 20)->default('Pcs');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 3. Centralized Approval Engine Requests
        Schema::create('approval_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('approval_type', 40); // requisition, purchase_order, expense, maintenance
            $table->unsignedBigInteger('reference_id');
            $table->string('reference_no', 60);
            $table->string('title');
            $table->string('department', 60)->nullable();
            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('priority', 20)->default('medium');
            $table->string('status', 30)->default('pending'); // pending, approved, rejected, revision_requested
            $table->text('comments')->nullable();
            $table->timestamp('actioned_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approval_requests');
        Schema::dropIfExists('requisition_items');
        Schema::dropIfExists('store_requisitions');
    }
};
