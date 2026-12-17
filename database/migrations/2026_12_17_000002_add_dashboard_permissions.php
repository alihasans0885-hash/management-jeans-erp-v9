<?php

use App\Models\Permission;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['store' => 'Store', 'purchase' => 'Purchase', 'production' => 'Production', 'sales' => 'Sales', 'accounts' => 'Accounts', 'it' => 'IT', 'hr' => 'HR'] as $key => $label) {
            Permission::firstOrCreate(['slug' => "$key.dashboard"],
                ['module' => "$label department", 'name' => "$label: Dashboard", 'description' => "$label: Dashboard"]);
        }
    }

    public function down(): void {}
};
