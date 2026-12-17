<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\Organization;
use App\Models\Role;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with genuine production defaults.
     */
    public function run(): void
    {
        // 1. Primary Organization (JMCL)
        $org = Organization::firstOrCreate(
            ['id' => 1],
            [
                'name' => 'JMCL',
                'code' => 'JMCL-MAIN',
                'tagline' => 'Jeans Manufacturing Company Ltd.',
                'sub_title' => 'Executive Analytics & Industrial Business Intelligence',
                'address' => 'Jeans Manufacturing Company Ltd. • Joydebpur Complex, Dhaka',
                'email' => 'admin@jmcl.com',
                'phone' => '+880 1700-000000',
                'currency' => 'BDT',
                'currency_symbol' => '৳',
                'tax_number' => 'TAX-BD-9948201',
                'is_active' => true,
            ]
        );

        // 2. Core Manufacturing Branches
        $branchHq = Branch::firstOrCreate(
            ['code' => 'JMCL-HQ-01'],
            [
                'organization_id' => $org->id,
                'name' => 'Global Head Office - Dhaka',
                'email' => 'hq@jmclbd.com',
                'phone' => '+880 2 9887766',
                'address' => 'Mollik Tower, 3-14 Zoo Road, Mirpur-1, Dhaka 1216',
                'manager_name' => 'Ashraful Islam',
                'is_active' => true,
            ]
        );

        $branchPlant = Branch::firstOrCreate(
            ['code' => 'JMCL-PLANT-01'],
            [
                'organization_id' => $org->id,
                'name' => 'Gazipur Denim Manufacturing Complex',
                'email' => 'plant@jmclbd.com',
                'phone' => '+880 1711-223344',
                'address' => 'Joydebpur Industrial Belt, Gazipur',
                'manager_name' => 'Kabir Hossain',
                'is_active' => true,
            ]
        );

        // 3. Core Manufacturing Warehouses
        $warehouses = [
            ['code' => 'EANS-RM-01', 'name' => 'Central Raw Materials Store (eStore)', 'address' => 'Building A, Ground Floor, Gazipur Complex', 'is_default' => true],
            ['code' => 'EANS-FG-04', 'name' => 'Finished Goods Warehouse', 'address' => 'Building C, Export Loading Bay, Gazipur Complex', 'is_default' => false],
            ['code' => 'WH-CUT-01', 'name' => 'Cutting RM & Marker Staging Hub', 'address' => 'Floor 2, Cutting Section', 'is_default' => false],
            ['code' => 'WH-SEW-02', 'name' => 'Sewing Floor Material Feed Store', 'address' => 'Floor 3, Sewing Lines 1-8', 'is_default' => false],
            ['code' => 'WH-WASH-03', 'name' => 'Washing & Wet Chemicals Store', 'address' => 'Washing Shed, Industrial ETP Zone', 'is_default' => false],
            ['code' => 'WH-TRIM-05', 'name' => 'Trims, Buttons & Zipper Vault', 'address' => 'Accessories Cage, Store Section', 'is_default' => false],
            ['code' => 'WH-EXP-06', 'name' => 'Export Inspection & Carton Hub', 'address' => 'Dispatch Staging Area', 'is_default' => false],
        ];

        foreach ($warehouses as $wh) {
            Warehouse::firstOrCreate(
                ['code' => $wh['code']],
                [
                    'organization_id' => $org->id,
                    'branch_id' => $branchPlant->id,
                    'name' => $wh['name'],
                    'phone' => '+880 1700-000000',
                    'address' => $wh['address'],
                    'is_default' => $wh['is_default'],
                    'is_active' => true,
                ]
            );
        }

        // 4. Default Super Admin User
        User::firstOrCreate(
            ['email' => 'admin@jmcl.com'],
            [
                'organization_id' => $org->id,
                'branch_id' => $branchHq->id,
                'name' => 'Marcus Sterling',
                'password' => Hash::make('password'),
                'role' => 'Super Admin',
                'phone' => '+880 1700-000000',
                'is_active' => true,
            ]
        );

        // 5. Clean Chart of Accounts (0.00 Balances - Real Ledger Driven)
        $accounts = [
            ['code' => '1010', 'name' => 'Cash in Vault', 'type' => 'asset', 'subtype' => 'cash', 'opening_balance' => 0, 'current_balance' => 0],
            ['code' => '1020', 'name' => 'Corporate Operating Bank Account', 'type' => 'asset', 'subtype' => 'bank', 'opening_balance' => 0, 'current_balance' => 0, 'bank_name' => 'Dutch-Bangla Bank / Standard Chartered', 'account_number' => 'ACC-JMCL-2026-01'],
            ['code' => '1030', 'name' => 'bKash / Nagad / MFS Gateway', 'type' => 'asset', 'subtype' => 'mfs', 'opening_balance' => 0, 'current_balance' => 0],
            ['code' => '1100', 'name' => 'Accounts Receivable (Debtors)', 'type' => 'asset', 'subtype' => 'accounts_receivable', 'opening_balance' => 0, 'current_balance' => 0],
            ['code' => '1200', 'name' => 'Merchandise & Raw Inventory Asset', 'type' => 'asset', 'subtype' => 'inventory', 'opening_balance' => 0, 'current_balance' => 0],
            ['code' => '2010', 'name' => 'Accounts Payable (Vendors)', 'type' => 'liability', 'subtype' => 'accounts_payable', 'opening_balance' => 0, 'current_balance' => 0],
            ['code' => '3010', 'name' => 'Shareholder Paid-Up Equity', 'type' => 'equity', 'subtype' => 'equity', 'opening_balance' => 0, 'current_balance' => 0],
            ['code' => '4010', 'name' => 'Commercial Sales Revenue', 'type' => 'income', 'subtype' => 'sales_revenue', 'opening_balance' => 0, 'current_balance' => 0],
            ['code' => '5010', 'name' => 'Cost of Goods Sold (COGS)', 'type' => 'expense', 'subtype' => 'cogs', 'opening_balance' => 0, 'current_balance' => 0],
            ['code' => '6010', 'name' => 'Factory Utilities, Boiler & Power', 'type' => 'expense', 'subtype' => 'operating_expense', 'opening_balance' => 0, 'current_balance' => 0],
            ['code' => '6020', 'name' => 'Factory Labor & Staff Salaries', 'type' => 'expense', 'subtype' => 'operating_expense', 'opening_balance' => 0, 'current_balance' => 0],
        ];

        foreach ($accounts as $acc) {
            Account::firstOrCreate(
                ['code' => $acc['code']],
                array_merge($acc, ['organization_id' => $org->id])
            );
        }

        // 6. Default Clean Retail Buyer & Denim Mill Supplier
        Customer::firstOrCreate(
            ['email' => 'retail@jmclbd.com'],
            [
                'organization_id' => $org->id,
                'name' => 'Walk-in Retail Buyer',
                'company_name' => 'JMCL Retail Counter',
                'phone' => '+880 1700-000001',
                'address' => 'Dhaka, Bangladesh',
                'opening_balance' => 0.00,
                'current_balance' => 0.00,
                'status' => 'active',
            ]
        );

        Supplier::firstOrCreate(
            ['email' => 'commercial@apexdenim.com'],
            [
                'organization_id' => $org->id,
                'name' => 'Apex Denim Mills & Textile Ltd.',
                'company_name' => 'Apex Denim Mills Ltd.',
                'phone' => '+880 1700-000002',
                'address' => 'Shafipur, Gazipur, Bangladesh',
                'tax_id' => 'SUP-BD-89012',
                'opening_balance' => 0.00,
                'current_balance' => 0.00,
                'status' => 'active',
            ]
        );

        // 7. Seed Enterprise Admin (Departments, Roles, Permissions, Workflows)
        $this->call(EnterpriseAdminSeeder::class);

        // 8. Seed Dynamic Department Catalog Categories
        $this->call(DynamicDepartmentCatalogSeeder::class);

        // 9. Seed Authentic Jeans Manufacturing Items & BOM Specifications
        $this->call(JeansManufacturingItemSeeder::class);

        // 10. Seed Denim Washing & Dyeing Master
        $this->call(WashAndDyeSeeder::class);
    }
}
