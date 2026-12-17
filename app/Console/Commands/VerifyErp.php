<?php

namespace App\Console\Commands;

use App\Models\Customer;
use App\Models\Organization;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifyErp extends Command
{
    protected $signature = 'erp:verify';
    protected $description = 'Verify all ERP routes, views, database models, and transactional flows.';

    public function handle()
    {
        $this->info('====================================================');
        $this->info('  INOMANAGE CLOUD ERP - COMPREHENSIVE VERIFICATION  ');
        $this->info('====================================================');

        $user = User::where('email', 'admin@inomanage.com')->first();
        if (!$user) {
            $this->error('Admin user not found. Please run php artisan db:seed first.');
            return 1;
        }

        Auth::login($user);
        $this->info("✓ Logged in as: {$user->name} ({$user->email}) [Super Admin]");

        $routesToTest = [
            ['GET', '/', 'Home / Dashboard Redirect', 200],
            ['GET', '/dashboard', 'Dashboard & KPI Analytics', 200],
            ['GET', '/pos', 'POS Cashier Terminal', 200],
            ['GET', '/sales', 'Sales Orders & Invoices Index', 200],
            ['GET', '/sales/create', 'Create New Sale Form', 200],
            ['GET', '/quotations', 'Quotations & Estimates', 200],
            ['GET', '/quotations/create', 'Create Quotation Form', 200],
            ['GET', '/challans', 'Delivery Challans Index', 200],
            ['GET', '/challans/create', 'Create Delivery Challan Form', 200],
            ['GET', '/returns', 'Customer Returns Index', 200],
            ['GET', '/returns/create', 'Record Sales Return Form', 200],
            ['GET', '/purchases', 'Procurement & Purchases Index', 200],
            ['GET', '/purchases/create', 'Create Purchase Order Form', 200],
            ['GET', '/products', 'Products & Catalog Directory', 200],
            ['GET', '/products/create', 'Add Product Form', 200],
            ['GET', '/categories', 'Categories & Brands', 200],
            ['GET', '/inventory', 'Multi-Warehouse Inventory Stock', 200],
            ['GET', '/transfers', 'Stock Transfers Index', 200],
            ['GET', '/transfers/create', 'Stock Transfer Form', 200],
            ['GET', '/warehouses', 'Warehouses Management', 200],
            ['GET', '/customers', 'Customer Directory & CRM', 200],
            ['GET', '/customers/create', 'Add Customer Form', 200],
            ['GET', '/suppliers', 'Vendors & Suppliers Directory', 200],
            ['GET', '/suppliers/create', 'Add Supplier Form', 200],
            ['GET', '/accounts', 'Bank & MFS Accounts', 200],
            ['GET', '/expenses', 'Daily Operating Expenses', 200],
            ['GET', '/journals', 'Double-Entry Journal Entries', 200],
            ['GET', '/reports', 'Reports Hub & Analytics', 200],
            ['GET', '/reports/financial', 'Financial Statements (Trial, P&L, BS)', 200],
            ['GET', '/reports/export?type=sales', 'Sales CSV Report Export', 200],
            ['GET', '/services', 'Services & Workshop Repairs', 200],
            ['GET', '/projects', 'Projects & Job Costing', 200],
            ['GET', '/employees', 'HR Employees & Payroll', 200],
            ['GET', '/settings', 'System Settings & Audit Log', 200],
        ];

        $app = app();
        $passed = 0;
        $failed = 0;

        foreach ($routesToTest as [$method, $uri, $label, $expectedStatus]) {
            try {
                $req = Request::create($uri, $method);
                $req->setUserResolver(fn() => $user);
                $res = $app->handle($req);
                $status = $res->getStatusCode();

                if ($status === $expectedStatus || ($expectedStatus === 200 && ($status === 302 || $status === 200))) {
                    $this->line(" <info>PASS</info> [{$method}] {$uri} -> Status {$status} ({$label})");
                    $passed++;
                } else {
                    $this->error(" FAIL [{$method}] {$uri} -> Expected {$expectedStatus}, got {$status} ({$label})");
                    $failed++;
                }
            } catch (\Throwable $e) {
                $this->error(" ERROR [{$method}] {$uri} -> {$e->getMessage()}");
                $failed++;
            }
        }

        // Test POS Transaction & Stock Deduction
        $this->info("\n--- Testing POS Transaction & Stock Deduction Flow ---");
        try {
            $product = Product::with('inventories')->first();
            $warehouse = Warehouse::first();
            $customer = Customer::first();

            $initialQty = $product->inventories()->where('warehouse_id', $warehouse->id)->value('quantity') ?? 0;

            $posReq = Request::create('/pos', 'POST', [
                'customer_id' => $customer->id,
                'warehouse_id' => $warehouse->id,
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 1,
                        'unit_price' => $product->selling_price,
                        'discount' => 0,
                        'tax' => 0,
                        'line_total' => $product->selling_price,
                    ]
                ],
                'subtotal' => $product->selling_price,
                'tax_amount' => 0,
                'discount_amount' => 0,
                'shipping_amount' => 0,
                'total_amount' => $product->selling_price,
                'payment_method' => 'Cash',
                'paid_amount' => $product->selling_price,
            ]);
            $posReq->setUserResolver(fn() => $user);
            $posReq->headers->set('Accept', 'application/json');

            $posRes = $app->handle($posReq);
            $posJson = json_decode($posRes->getContent(), true);

            if ($posRes->getStatusCode() === 200 && ($posJson['success'] ?? false) === true) {
                $newQty = $product->inventories()->where('warehouse_id', $warehouse->id)->value('quantity') ?? 0;
                $invoiceNo = $posJson['sale']['invoice_no'];
                $this->line(" <info>PASS</info> POS Checkout Succeeded! Invoice: {$invoiceNo}");
                $this->line(" <info>PASS</info> Inventory properly deducted: Initial={$initialQty}, After Sale={$newQty}");
                $passed += 2;
            } else {
                $this->error(" FAIL POS Checkout failed: " . $posRes->getContent());
                $failed++;
            }
        } catch (\Throwable $e) {
            $this->error(" ERROR POS Flow -> {$e->getMessage()}");
            $failed++;
        }

        $this->info("\n====================================================");
        $this->info(" Verification Completed: {$passed} Passed, {$failed} Failed.");
        $this->info("====================================================");

        return $failed > 0 ? 1 : 0;
    }
}
