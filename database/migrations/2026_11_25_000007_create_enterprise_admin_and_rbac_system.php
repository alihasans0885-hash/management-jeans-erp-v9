<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Dynamic Departments Table
        if (!Schema::hasTable('departments')) {
            Schema::create('departments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
                $table->string('name', 100);
                $table->string('code', 30)->unique(); // e.g. "STORE", "CUTTING", "SEWING"
                $table->text('description')->nullable();
                $table->foreignId('head_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('manager_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('parent_id')->nullable()->constrained('departments')->nullOnDelete();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 2. Department User Pivot (for primary & secondary assignments)
        if (!Schema::hasTable('department_user')) {
            Schema::create('department_user', function (Blueprint $table) {
                $table->id();
                $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->boolean('is_primary')->default(false);
                $table->string('role_title', 100)->nullable();
                $table->timestamps();
            });
        }

        // 3. User Permission Overrides (allow explicit grant or revoke per user)
        if (!Schema::hasTable('user_permissions')) {
            Schema::create('user_permissions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
                $table->boolean('is_granted')->default(true); // true = override allow, false = override deny
                $table->foreignId('granted_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->unique(['user_id', 'permission_id']);
            });
        }

        // 4. Warehouse Access Control (granular warehouse scoping per user)
        if (!Schema::hasTable('user_warehouses')) {
            Schema::create('user_warehouses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
                $table->boolean('is_primary')->default(false);
                $table->boolean('can_view')->default(true);
                $table->boolean('can_issue')->default(true);
                $table->boolean('can_transfer')->default(true);
                $table->boolean('can_adjust')->default(false);
                $table->timestamps();
                $table->unique(['user_id', 'warehouse_id']);
            });
        }

        // 5. Employee Task Assignments & Tracking
        if (!Schema::hasTable('erp_tasks')) {
            Schema::create('erp_tasks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
                $table->string('task_no', 40)->unique(); // e.g. TSK-202611-0001
                $table->string('title', 255);
                $table->text('description')->nullable();
                $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
                $table->string('priority', 20)->default('medium'); // low, medium, high, urgent
                $table->date('due_date')->nullable();
                $table->string('status', 30)->default('pending'); // pending, in_progress, on_hold, completed, cancelled
                $table->integer('progress_percent')->default(0);
                $table->string('related_module', 50)->nullable(); // e.g. "inventory", "purchase", "cutting", "transport"
                $table->string('related_reference', 100)->nullable(); // e.g. "PO-202611-0012"
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }

        // 6. Dynamic Approval Workflows
        if (!Schema::hasTable('approval_workflows')) {
            Schema::create('approval_workflows', function (Blueprint $table) {
                $table->id();
                $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
                $table->string('name', 120);
                $table->string('module', 50); // e.g. "store_requisition", "purchase_order", "stock_adjustment", "expense"
                $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
                $table->decimal('min_amount', 15, 2)->default(0);
                $table->decimal('max_amount', 15, 2)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('approval_workflow_stages')) {
            Schema::create('approval_workflow_stages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('approval_workflow_id')->constrained('approval_workflows')->cascadeOnDelete();
                $table->integer('stage_order')->default(1);
                $table->string('stage_name', 100);
                $table->string('approver_type', 30)->default('role'); // role, department_head, user
                $table->foreignId('role_id')->nullable()->constrained('roles')->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->boolean('can_reject')->default(true);
                $table->timestamps();
            });
        }

        // 7. Security Logs & Access Audits
        if (!Schema::hasTable('security_logs')) {
            Schema::create('security_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('event_type', 50); // login_success, login_failed, role_changed, permission_overridden, account_locked, unauthorized_access
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->text('description')->nullable();
                $table->json('payload')->nullable();
                $table->string('severity', 20)->default('info'); // info, warning, danger
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('security_logs');
        Schema::dropIfExists('approval_workflow_stages');
        Schema::dropIfExists('approval_workflows');
        Schema::dropIfExists('erp_tasks');
        Schema::dropIfExists('user_warehouses');
        Schema::dropIfExists('user_permissions');
        Schema::dropIfExists('department_user');
        Schema::dropIfExists('departments');
    }
};
