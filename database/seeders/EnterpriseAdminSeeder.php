<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Department;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use App\Models\Warehouse;

class EnterpriseAdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Enterprise Departments
        $departments = [
            ['code' => 'ADMIN', 'name' => 'Administration & Management', 'description' => 'General Administration, Executive Office & Compliance'],
            ['code' => 'STORE', 'name' => 'Store & Inventory Management', 'description' => 'Raw Materials, Fabrics, Accessories, Finished Goods Warehousing'],
            ['code' => 'PURCHASE', 'name' => 'Procurement & Purchasing', 'description' => 'Supplier sourcing, Purchase Orders, Fabric & Trim procurement'],
            ['code' => 'CUTTING', 'name' => 'Cutting Department', 'description' => 'Fabric Roll Laying, Spreading, Pattern Cutting & Bundling'],
            ['code' => 'SEWING', 'name' => 'Sewing Department', 'description' => 'Assembly line, stitching, sewing operations, trims attachment'],
            ['code' => 'WASHING', 'name' => 'Washing & Dry Process', 'description' => 'Enzyme, Stone, Bleach, Whisker, Hand Sanding & Ozone washing'],
            ['code' => 'FINISHING', 'name' => 'Finishing & Packaging', 'description' => 'Thread trimming, Buttoning, Riveting, Ironing, Folding & Poly packing'],
            ['code' => 'QC', 'name' => 'Quality Control & Assurance', 'description' => 'Inline inspection, Endline audit, AQL 2.5 final inspection'],
            ['code' => 'TRANSPORT', 'name' => 'Transport & Logistics', 'description' => 'Fleet management, driver dispatch, container shipments, port delivery'],
            ['code' => 'ACCOUNTS', 'name' => 'Accounts & Commercial Finance', 'description' => 'Billing, LC payments, invoices, journal entries, payroll'],
            ['code' => 'HR', 'name' => 'Human Resources & Compliance', 'description' => 'Recruitment, attendance, worker safety, payroll & labor compliance'],
            ['code' => 'MAINTENANCE', 'name' => 'Mechanical & Plant Maintenance', 'description' => 'Machine repairs, boiler, generator, compressor maintenance'],
            ['code' => 'IT', 'name' => 'IT & Systems Administration', 'description' => 'Network infrastructure, ERP access, RFID & Barcode devices'],
            ['code' => 'SAMPLING', 'name' => 'Sampling & Product Development', 'description' => 'Buyer sample development, proto pattern design, tech pack reviews'],
            ['code' => 'SECURITY', 'name' => 'Factory Security & Gate Control', 'description' => 'Gate pass tracking, visitor log, vehicle check-in & barcode dispatch'],
        ];

        foreach ($departments as $dept) {
            Department::updateOrCreate(
                ['code' => $dept['code']],
                [
                    'name' => $dept['name'],
                    'description' => $dept['description'],
                    'is_active' => true,
                ]
            );
        }

        // 2. Seed Enterprise Roles
        $roles = [
            ['slug' => 'super-admin', 'name' => 'Super Administrator', 'description' => 'Full unrestricted access to all ERP modules and security controls'],
            ['slug' => 'admin', 'name' => 'Administrator', 'description' => 'Company-wide administrative oversight and operational configurations'],
            ['slug' => 'general-manager', 'name' => 'General Manager (Factory)', 'description' => 'Plant-level executive management, high-value approvals & reporting'],
            ['slug' => 'store-manager', 'name' => 'Store & Inventory Manager', 'description' => 'Oversight of fabric, trim, and chemical stores, stock adjustments'],
            ['slug' => 'store-officer', 'name' => 'Store Officer', 'description' => 'Material receipt (GRN), issuing to production lines, bin tracking'],
            ['slug' => 'purchase-manager', 'name' => 'Purchase Manager', 'description' => 'Supplier negotiation, Purchase Order approvals, supplier scoring'],
            ['slug' => 'procurement-officer', 'name' => 'Procurement Officer', 'description' => 'PR processing, RFQ floatation, purchase order creation'],
            ['slug' => 'cutting-incharge', 'name' => 'Cutting Incharge', 'description' => 'Fabric roll inspection, cut orders, bundle generation, cutting yields'],
            ['slug' => 'sewing-incharge', 'name' => 'Sewing Floor Incharge', 'description' => 'Line balancing, hourly output tracking, line feeding & bundle scanning'],
            ['slug' => 'washing-incharge', 'name' => 'Washing Incharge', 'description' => 'Wash recipes, chemical usage, batch loading, drying & curing control'],
            ['slug' => 'finishing-incharge', 'name' => 'Finishing Incharge', 'description' => 'Ironing, tagging, packaging, carton barcode generation, box packing'],
            ['slug' => 'qc-manager', 'name' => 'Quality Control Manager', 'description' => 'AQL inspections, defect analysis, rejection rates, pass/fail audits'],
            ['slug' => 'qc-inspector', 'name' => 'QC Inspector', 'description' => 'Inline checking, measurement audits, 4-point fabric roll inspection'],
            ['slug' => 'production-manager', 'name' => 'Production Manager', 'description' => 'Overall production scheduling, target tracking, floor coordination'],
            ['slug' => 'transport-manager', 'name' => 'Transport & Fleet Manager', 'description' => 'Vehicle dispatch, fleet maintenance, driver rosters, trip sheets'],
            ['slug' => 'transport-dispatcher', 'name' => 'Logistics Dispatcher', 'description' => 'Container loading, gate pass issuing, tracking cargo delivery'],
            ['slug' => 'commercial-manager', 'name' => 'Commercial & Accounts Manager', 'description' => 'LC management, buyer invoicing, financial statements, bank recon'],
            ['slug' => 'accountant', 'name' => 'Accountant', 'description' => 'Voucher entries, expense management, supplier payment entries'],
            ['slug' => 'hr-manager', 'name' => 'HR & Compliance Manager', 'description' => 'Worker attendance, payroll generation, compliance audits, onboarding'],
            ['slug' => 'maintenance-engineer', 'name' => 'Maintenance Engineer', 'description' => 'Preventive maintenance scheduling, breakdown logs, spare parts'],
            ['slug' => 'it-administrator', 'name' => 'IT & Systems Admin', 'description' => 'User account maintenance, barcode printer setup, data backup checks'],
            ['slug' => 'auditor', 'name' => 'Internal Auditor', 'description' => 'Read-only access to all transactions, audit trails, and financial books'],
            ['slug' => 'operator', 'name' => 'Floor Operator', 'description' => 'Barcode scanning station, bundle pass recording, basic data entry'],
        ];

        $roleModels = [];
        foreach ($roles as $r) {
            $roleModels[$r['slug']] = Role::updateOrCreate(
                ['slug' => $r['slug']],
                ['name' => $r['name'], 'description' => $r['description']]
            );
        }

        // 3. Seed Comprehensive Permissions Matrix
        $permissionDefs = [
            // Admin & RBAC
            'admin.access' => ['name' => 'Access Admin Center', 'module' => 'Administration'],
            'admin.users.manage' => ['name' => 'Manage Users & Credentials', 'module' => 'Administration'],
            'admin.roles.manage' => ['name' => 'Manage Roles & Permissions', 'module' => 'Administration'],
            'admin.departments.manage' => ['name' => 'Manage Departments & Rosters', 'module' => 'Administration'],
            'admin.security.view' => ['name' => 'View Security & Audit Logs', 'module' => 'Administration'],
            'admin.workflows.manage' => ['name' => 'Manage Approval Workflows', 'module' => 'Administration'],
            'admin.tasks.manage' => ['name' => 'Manage & Assign ERP Tasks', 'module' => 'Administration'],

            // Inventory & Store
            'inventory.view' => ['name' => 'View Inventory & Stock', 'module' => 'Store & Inventory'],
            'inventory.create' => ['name' => 'Create & Ingest Stock Items', 'module' => 'Store & Inventory'],
            'inventory.edit' => ['name' => 'Edit Inventory Items', 'module' => 'Store & Inventory'],
            'inventory.adjust' => ['name' => 'Perform Stock Adjustments', 'module' => 'Store & Inventory'],
            'inventory.transfer' => ['name' => 'Transfer Stock Between Warehouses', 'module' => 'Store & Inventory'],
            'inventory.delete' => ['name' => 'Delete Stock Records', 'module' => 'Store & Inventory'],

            // Accessories & Jeans Specific
            'accessories.view' => ['name' => 'View Jeans Accessories Catalog', 'module' => 'Jeans Manufacturing'],
            'accessories.manage' => ['name' => 'Manage Trims, Zippers, Rivets & Labels', 'module' => 'Jeans Manufacturing'],
            'barcode.scan' => ['name' => 'Access Barcode & Roll Scanner', 'module' => 'Jeans Manufacturing'],
            'barcode.box_scan' => ['name' => 'Access Box & Carton Packing Scanner', 'module' => 'Jeans Manufacturing'],
            'barcode.print' => ['name' => 'Print Barcode Labels & QR Hangtags', 'module' => 'Jeans Manufacturing'],

            // Purchase & Procurement
            'purchase.view' => ['name' => 'View Purchase Orders & Requisitions', 'module' => 'Purchase'],
            'purchase.create' => ['name' => 'Create Purchase Orders', 'module' => 'Purchase'],
            'purchase.approve' => ['name' => 'Approve Purchase Orders', 'module' => 'Purchase'],
            'suppliers.manage' => ['name' => 'Manage Suppliers & Vendor Scoring', 'module' => 'Purchase'],

            // Production & Factory Lines
            'production.view' => ['name' => 'View Production Schedules & Progress', 'module' => 'Production'],
            'production.create' => ['name' => 'Create Production Orders & BOMs', 'module' => 'Production'],
            'production.cutting' => ['name' => 'Manage Cutting Operations & Rolls', 'module' => 'Production'],
            'production.sewing' => ['name' => 'Manage Sewing Operations & Lines', 'module' => 'Production'],
            'production.washing' => ['name' => 'Manage Washing Operations & Recipes', 'module' => 'Production'],
            'production.finishing' => ['name' => 'Manage Finishing & Ironing Lines', 'module' => 'Production'],
            'production.qc' => ['name' => 'Execute Quality Control Inspections', 'module' => 'Production'],

            // Transport & Fleet
            'transport.view' => ['name' => 'View Fleet, Drivers & Trips', 'module' => 'Transport'],
            'transport.manage' => ['name' => 'Manage Vehicles, Gate Pass & Dispatch', 'module' => 'Transport'],

            // Accounts & Commercial
            'accounts.view' => ['name' => 'View Ledgers & Balance Sheets', 'module' => 'Accounts'],
            'accounts.vouchers' => ['name' => 'Create Journal & Payment Vouchers', 'module' => 'Accounts'],
            'accounts.reports' => ['name' => 'Generate Profit & Loss / Financial Statements', 'module' => 'Accounts'],

            // HR & Compliance
            'hr.view' => ['name' => 'View Employee Directory & Records', 'module' => 'Human Resources'],
            'hr.manage' => ['name' => 'Manage Employees, Payroll & Attendance', 'module' => 'Human Resources'],

            // Reports & Exports
            'reports.view' => ['name' => 'View Operational & Inventory Reports', 'module' => 'Reports'],
            'reports.export' => ['name' => 'Export Data to Excel, PDF & CSV', 'module' => 'Reports'],
        ];

        $permissionModels = [];
        foreach ($permissionDefs as $slug => $data) {
            $permissionModels[$slug] = Permission::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $data['name'],
                    'module' => $data['module'],
                    'description' => $data['name'],
                ]
            );
        }

        // 4. Attach Full Permissions to Super Admin and Admin
        $allPermissionIds = array_map(fn($p) => $p->id, $permissionModels);
        $roleModels['super-admin']->permissions()->sync($allPermissionIds);
        $roleModels['admin']->permissions()->sync($allPermissionIds);

        // Assign Specific Permissions to Operational Roles
        $roleModels['store-manager']->permissions()->sync([
            $permissionModels['inventory.view']->id,
            $permissionModels['inventory.create']->id,
            $permissionModels['inventory.edit']->id,
            $permissionModels['inventory.adjust']->id,
            $permissionModels['inventory.transfer']->id,
            $permissionModels['accessories.view']->id,
            $permissionModels['accessories.manage']->id,
            $permissionModels['barcode.scan']->id,
            $permissionModels['barcode.box_scan']->id,
            $permissionModels['barcode.print']->id,
            $permissionModels['purchase.view']->id,
            $permissionModels['reports.view']->id,
            $permissionModels['reports.export']->id,
        ]);

        $roleModels['production-manager']->permissions()->sync([
            $permissionModels['production.view']->id,
            $permissionModels['production.create']->id,
            $permissionModels['production.cutting']->id,
            $permissionModels['production.sewing']->id,
            $permissionModels['production.washing']->id,
            $permissionModels['production.finishing']->id,
            $permissionModels['production.qc']->id,
            $permissionModels['accessories.view']->id,
            $permissionModels['barcode.scan']->id,
            $permissionModels['reports.view']->id,
        ]);

        // 5. Link Admin User to Super Admin Role, Store Department & All Warehouses
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'System Administrator',
                'password' => bcrypt('12345678'),
                'role' => 'Super Admin',
                'is_active' => true,
            ]
        );
        $superAdmin->roles()->syncWithoutDetaching([$roleModels['super-admin']->id]);

        $adminDept = Department::where('code', 'ADMIN')->first();
        if ($adminDept) {
            $superAdmin->departments()->syncWithoutDetaching([
                $adminDept->id => ['is_primary' => true, 'role_title' => 'Chief Technology Officer']
            ]);
            $adminDept->update(['head_user_id' => $superAdmin->id]);
        }

        // Grant access to all warehouses
        $warehouses = Warehouse::all();
        foreach ($warehouses as $wh) {
            DB::table('user_warehouses')->updateOrInsert(
                ['user_id' => $superAdmin->id, 'warehouse_id' => $wh->id],
                [
                    'is_primary' => $wh->id === 1,
                    'can_view' => true,
                    'can_issue' => true,
                    'can_transfer' => true,
                    'can_adjust' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        // 6. Seed Sample Workflows
        $storeDept = Department::where('code', 'STORE')->first();
        $purchaseDept = Department::where('code', 'PURCHASE')->first();

        $wf1 = \App\Models\ApprovalWorkflow::updateOrCreate(
            ['name' => 'Fabric & Material Store Requisition'],
            [
                'module' => 'store_requisition',
                'department_id' => $storeDept?->id,
                'min_amount' => 0,
                'max_amount' => 500000,
                'is_active' => true,
            ]
        );
        $wf1->stages()->delete();
        $wf1->stages()->createMany([
            ['stage_order' => 1, 'stage_name' => 'Floor Incharge Endorsement', 'approver_type' => 'role', 'role_id' => $roleModels['cutting-incharge']->id],
            ['stage_order' => 2, 'stage_name' => 'Store Manager Approval', 'approver_type' => 'role', 'role_id' => $roleModels['store-manager']->id],
            ['stage_order' => 3, 'stage_name' => 'General Manager Final Signoff', 'approver_type' => 'role', 'role_id' => $roleModels['general-manager']->id],
        ]);

        $wf2 = \App\Models\ApprovalWorkflow::updateOrCreate(
            ['name' => 'Major Raw Material Purchase Order (> $10k)'],
            [
                'module' => 'purchase_order',
                'department_id' => $purchaseDept?->id,
                'min_amount' => 10000,
                'max_amount' => null,
                'is_active' => true,
            ]
        );
        $wf2->stages()->delete();
        $wf2->stages()->createMany([
            ['stage_order' => 1, 'stage_name' => 'Purchase Manager Scrutiny', 'approver_type' => 'role', 'role_id' => $roleModels['purchase-manager']->id],
            ['stage_order' => 2, 'stage_name' => 'Commercial Finance Audit', 'approver_type' => 'role', 'role_id' => $roleModels['commercial-manager']->id],
            ['stage_order' => 3, 'stage_name' => 'Managing Director Approval', 'approver_type' => 'role', 'role_id' => $roleModels['super-admin']->id],
        ]);

        // 7. Seed Sample ERP Tasks
        \App\Models\ErpTask::updateOrCreate(
            ['task_no' => 'TSK-202611-001'],
            [
                'title' => 'Calibrate Denim Fabric Roll Width & Shrinkage Testers',
                'description' => 'Perform 4-point fabric roll inspection machine calibration before processing 20,000 yards Selvedge denim.',
                'department_id' => Department::where('code', 'CUTTING')->value('id'),
                'assigned_to' => $superAdmin->id,
                'created_by' => $superAdmin->id,
                'priority' => 'high',
                'due_date' => now()->addDays(2),
                'status' => 'in_progress',
                'progress_percent' => 65,
                'related_module' => 'cutting',
                'related_reference' => 'CUT-ORD-202611-001',
            ]
        );

        \App\Models\ErpTask::updateOrCreate(
            ['task_no' => 'TSK-202611-002'],
            [
                'title' => 'Carton QR Code & Barcode Dispatch Audit for Levis Export Lot',
                'description' => 'Verify carton scanner counts against export packing list (1,200 cartons, 14,400 jeans).',
                'department_id' => Department::where('code', 'FINISHING')->value('id'),
                'assigned_to' => $superAdmin->id,
                'created_by' => $superAdmin->id,
                'priority' => 'urgent',
                'due_date' => now()->addDay(),
                'status' => 'pending',
                'progress_percent' => 20,
                'related_module' => 'finishing',
                'related_reference' => 'BOX-LOT-8849',
            ]
        );

        // 8. Seed Security Log Example
        \App\Models\SecurityLog::create([
            'user_id' => $superAdmin->id,
            'event_type' => 'login_success',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
            'description' => 'Super Administrator authenticated successfully with 2FA verification.',
            'severity' => 'info',
            'payload' => ['auth_method' => 'web_session'],
        ]);
    }
}
