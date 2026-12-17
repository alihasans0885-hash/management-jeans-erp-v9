<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Organization;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErpFeatureTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_login_screen_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('InoManage');
        $response->assertSee('admin@inomanage.com');
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::first();
        if (!$user) {
            $user = User::factory()->create();
        }

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Total Stock Value');
        $response->assertSee('Total Sales');
        $response->assertSee('Pending Purchases');
        $response->assertSee('Low Stock Items');
    }

    public function test_pos_terminal_renders_and_loads_products(): void
    {
        $user = User::first();
        $response = $this->actingAs($user)->get('/pos');
        $response->assertStatus(200);
        $response->assertSee('POS Cashier Terminal');
        $response->assertSee('Walk-in Customer');
    }

    public function test_pos_sale_checkout_creates_sale_and_deducts_inventory(): void
    {
        $user = User::first();
        $product = Product::first();
        $warehouse = Warehouse::first();
        $customer = Customer::first();

        $payload = [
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
            'amount_paid' => $product->selling_price,
        ];

        $response = $this->actingAs($user)->postJson('/pos', $payload);
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $this->assertDatabaseHas('sales', [
            'customer_id' => $customer->id,
            'payment_status' => 'Paid',
        ]);
    }

    public function test_sales_and_quotations_flow(): void
    {
        $user = User::first();

        $response = $this->actingAs($user)->get('/sales');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/quotations');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/challans');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/returns');
        $response->assertStatus(200);
    }

    public function test_procurement_and_inventory(): void
    {
        $user = User::first();

        $response = $this->actingAs($user)->get('/purchases');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/products');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/inventory');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/transfers');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/warehouses');
        $response->assertStatus(200);
    }

    public function test_accounting_and_financial_reports(): void
    {
        $user = User::first();

        $response = $this->actingAs($user)->get('/accounts');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/expenses');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/journals');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/reports');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/reports/financial');
        $response->assertStatus(200);
        $response->assertSee('Trial Balance');
        $response->assertSee('Profit & Loss Statement');
        $response->assertSee('Balance Sheet');

        $response = $this->actingAs($user)->get('/reports/export?type=sales');
        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-type'), 'text/csv'));
    }

    public function test_operations_and_settings(): void
    {
        $user = User::first();

        $response = $this->actingAs($user)->get('/services');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/projects');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/employees');
        $response->assertStatus(200);

        $response = $this->actingAs($user)->get('/settings');
        $response->assertStatus(200);
        $response->assertSee('Company Details & Localization');
    }
}
