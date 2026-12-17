<?php

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $departments = ['management' => 'Management', 'store' => 'Store', 'purchase' => 'Purchase', 'production' => 'Production',
            'sales' => 'Sales', 'accounts' => 'Accounts', 'it' => 'IT', 'hr' => 'HR'];

        foreach ($departments as $key => $label) {
            $ids = [];
            foreach (['view' => 'View', 'create' => 'Add and process', 'edit' => 'Edit and approve', 'delete' => 'Delete'] as $action => $verb) {
                $name = "$label: $verb";
                $ids[$action] = Permission::firstOrCreate(['slug' => "$key.$action"],
                    ['module' => "$label department", 'name' => $name, 'description' => $name])->id;
            }
            $role = Role::firstOrCreate(['slug' => "dept-$key"],
                ['name' => "$label Department", 'description' => "$label staff: view and add only"]);
            // Edit and delete stay with the Super Admin until granted.
            $role->permissions()->syncWithoutDetaching([$ids['view'], $ids['create']]);
        }
    }

    public function down(): void {}
};
