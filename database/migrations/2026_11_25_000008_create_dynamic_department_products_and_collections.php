<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Upgrade categories table with department ownership, item_type, default unit, tracking requirements
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'code')) {
                $table->string('code', 50)->nullable()->after('slug');
            }
            if (!Schema::hasColumn('categories', 'department_id')) {
                $table->foreignId('department_id')->nullable()->after('parent_id')->constrained('departments')->nullOnDelete();
            }
            if (!Schema::hasColumn('categories', 'item_type')) {
                $table->string('item_type', 50)->default('raw_material')->after('department_id'); // raw_material, accessory, finished_goods, consumable, spare_part, chemical, packaging, it_equipment, office_supply, service
            }
            if (!Schema::hasColumn('categories', 'default_unit')) {
                $table->string('default_unit', 20)->default('Pcs')->after('item_type');
            }
            if (!Schema::hasColumn('categories', 'track_stock')) {
                $table->boolean('track_stock')->default(true)->after('default_unit');
            }
            if (!Schema::hasColumn('categories', 'track_batch')) {
                $table->boolean('track_batch')->default(false)->after('track_stock');
            }
            if (!Schema::hasColumn('categories', 'track_roll')) {
                $table->boolean('track_roll')->default(false)->after('track_batch');
            }
            if (!Schema::hasColumn('categories', 'requires_approval')) {
                $table->boolean('requires_approval')->default(false)->after('track_roll');
            }
            if (!Schema::hasColumn('categories', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('requires_approval');
            }
            if (!Schema::hasColumn('categories', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        // 2. Units table for dynamic units
        if (!Schema::hasTable('measurement_units')) {
            Schema::create('measurement_units', function (Blueprint $table) {
                $table->id();
                $table->string('name', 50); // Pieces, Yards, Kilograms, Gross, Cones, Sets, Box
                $table->string('code', 20)->unique(); // PCS, YDS, KG, GRS, CONE, SET, BOX
                $table->string('type', 30)->default('count'); // count, length, weight, area, volume
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 3. Dynamic Collections & Rule-based Groupings
        if (!Schema::hasTable('item_collections')) {
            Schema::create('item_collections', function (Blueprint $table) {
                $table->id();
                $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
                $table->string('name', 120);
                $table->string('slug', 140)->unique();
                $table->text('description')->nullable();
                $table->string('color', 20)->default('#3478F6');
                $table->string('icon', 50)->default('layers');
                $table->string('image')->nullable();
                $table->json('rule_criteria')->nullable(); // e.g. {"category_id": 5, "item_type": "accessory"}
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('collection_product')) {
            Schema::create('collection_product', function (Blueprint $table) {
                $table->id();
                $table->foreignId('item_collection_id')->constrained('item_collections')->cascadeOnDelete();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->boolean('is_auto_assigned')->default(false);
                $table->timestamps();
                $table->unique(['item_collection_id', 'product_id']);
            });
        }

        // 4. Dynamic Custom Fields Builder
        if (!Schema::hasTable('custom_field_definitions')) {
            Schema::create('custom_field_definitions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
                $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
                $table->string('field_name', 100);
                $table->string('field_key', 100); // e.g. "gsm", "zipper_teeth_material"
                $table->string('field_type', 30); // text, number, decimal, select, multi_select, date, boolean, color
                $table->boolean('is_required')->default(false);
                $table->string('default_value')->nullable();
                $table->string('placeholder')->nullable();
                $table->json('options')->nullable(); // For select / multi_select dropdown options
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->index(['department_id', 'category_id']);
            });
        }

        if (!Schema::hasTable('custom_field_values')) {
            Schema::create('custom_field_values', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
                $table->foreignId('custom_field_definition_id')->constrained('custom_field_definitions')->cascadeOnDelete();
                $table->text('value')->nullable();
                $table->timestamps();
                $table->unique(['product_id', 'custom_field_definition_id']);
            });
        }

        // 5. Upgrade products table with department_id, item_type, specifications, and garment/chemical fields
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'department_id')) {
                $table->foreignId('department_id')->nullable()->after('brand_id')->constrained('departments')->nullOnDelete();
            }
            if (!Schema::hasColumn('products', 'item_type')) {
                $table->string('item_type', 50)->default('product')->after('department_id');
            }
            if (!Schema::hasColumn('products', 'storage_rack')) {
                $table->string('storage_rack', 50)->nullable()->after('reorder_level');
            }
            if (!Schema::hasColumn('products', 'storage_shelf')) {
                $table->string('storage_shelf', 50)->nullable()->after('storage_rack');
            }
            if (!Schema::hasColumn('products', 'storage_bin')) {
                $table->string('storage_bin', 50)->nullable()->after('storage_shelf');
            }
            if (!Schema::hasColumn('products', 'supplier_id')) {
                $table->foreignId('supplier_id')->nullable()->after('brand_id')->constrained('suppliers')->nullOnDelete();
            }
            if (!Schema::hasColumn('products', 'specification')) {
                $table->text('specification')->nullable()->after('description');
            }
            if (!Schema::hasColumn('products', 'stock_tracking_type')) {
                $table->string('stock_tracking_type', 30)->default('track_stock')->after('item_type'); // track_stock, non_stock, consumable, asset, batch, roll, serial
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_field_values');
        Schema::dropIfExists('custom_field_definitions');
        Schema::dropIfExists('collection_product');
        Schema::dropIfExists('item_collections');
        Schema::dropIfExists('measurement_units');
    }
};
