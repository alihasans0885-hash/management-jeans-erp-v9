<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Enrich Products for Jeans Manufacturing Item Master
        Schema::table('products', function (Blueprint $table) {
            $table->string('qr_code')->nullable()->after('barcode');
            $table->string('subcategory')->nullable()->after('category_id');
            $table->string('specification')->nullable()->after('description');
            $table->string('color', 50)->nullable()->after('specification');
            $table->string('size', 50)->nullable()->after('color');
            $table->string('material', 100)->nullable()->after('size');
            $table->string('gsm', 30)->nullable()->after('material'); // e.g. 11.5 oz, 320 GSM
            $table->string('width', 30)->nullable()->after('gsm'); // e.g. 58/60 inch
            $table->string('length', 30)->nullable()->after('width');
            $table->string('weight', 30)->nullable()->after('length');
            $table->string('alternate_unit', 20)->nullable()->after('unit'); // Box, Roll, Cone, etc.
            $table->decimal('conversion_rate', 15, 4)->default(1)->after('alternate_unit'); // e.g. 1 Box = 500 Pcs
            $table->string('rack', 50)->nullable()->after('conversion_rate');
            $table->string('shelf', 50)->nullable()->after('rack');
            $table->string('bin', 50)->nullable()->after('shelf');
            $table->string('lot_number', 50)->nullable()->after('batch_number');
            $table->string('serial_number', 100)->nullable()->after('lot_number');
            $table->foreignId('preferred_supplier_id')->nullable()->after('brand_id')->constrained('suppliers')->nullOnDelete();
        });

        // 2. Packaging & Unit Conversions Configuration
        Schema::create('unit_conversions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('from_unit', 20); // e.g. CARTON, BOX, ROLL
            $table->string('to_unit', 20);   // e.g. PCS, YARD, METER
            $table->decimal('conversion_multiplier', 15, 4); // 1 CARTON = 20 BOX; 1 BOX = 500 PCS
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 3. Fabric Rolls Management with Unique Barcodes, Shades & Lot Tracking
        Schema::create('fabric_rolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete(); // Denim / Pocketing product
            $table->string('roll_no')->unique(); // e.g. ROL-DNM-2026-0001
            $table->string('barcode')->unique(); // Scannable barcode e.g. ROL88291001
            $table->string('fabric_code')->nullable();
            $table->string('fabric_name')->nullable();
            $table->string('fabric_type')->nullable(); // Stretch, Non-Stretch, Twill
            $table->string('color')->nullable();
            $table->string('shade')->nullable(); // e.g. Deep Indigo, Tint Blue, Grey Cast
            $table->string('gsm')->nullable();
            $table->string('width')->nullable();
            $table->string('lot_number')->nullable()->index();
            $table->string('batch_number')->nullable()->index();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
            $table->foreignId('purchase_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('roll_weight', 10, 2)->default(0); // in KG
            $table->decimal('original_length', 12, 2)->default(0); // in Yards or Meters
            $table->decimal('remaining_length', 12, 2)->default(0); // current live balance
            $table->date('received_date')->nullable();
            $table->string('status', 30)->default('available'); // available, reserved, issued, partially_used, returned, damaged, hold, consumed
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 4. Box & Carton Management with Unique Barcodes
        Schema::create('boxes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('box_code')->unique(); // e.g. BX-2026-00125
            $table->string('barcode')->unique(); // e.g. BOX99281001
            $table->string('box_name');
            $table->string('box_type')->default('accessory_box'); // carton, inner_box, accessory_box, trims_box
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->string('purchase_reference')->nullable();
            $table->foreignId('warehouse_id')->constrained()->cascadeOnDelete();
            $table->date('receiving_date')->nullable();
            $table->string('batch_number')->nullable();
            $table->string('status', 30)->default('stored'); // received, stored, partially_issued, issued, consumed
            $table->integer('total_items')->default(0);
            $table->decimal('total_quantity', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 5. Relational Box Contents (Multiple Items & Quantities per Box)
        Schema::create('box_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('box_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantity', 15, 2);
            $table->string('unit', 20)->default('Pcs');
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 6. Barcode Scan Logs & Transaction Session Tracking
        Schema::create('barcode_scan_logs', function (Blueprint $table) {
            $table->id();
            $table->string('scan_session_id')->index();
            $table->string('barcode')->index();
            $table->string('scanned_entity_type', 30); // product, fabric_roll, box, carton
            $table->unsignedBigInteger('scanned_entity_id')->nullable();
            $table->string('mode', 30); // receive, issue, transfer, count, bom_issue, return
            $table->foreignId('warehouse_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('quantity', 15, 2)->default(1);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference_no')->nullable();
            $table->boolean('is_posted')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barcode_scan_logs');
        Schema::dropIfExists('box_items');
        Schema::dropIfExists('boxes');
        Schema::dropIfExists('fabric_rolls');
        Schema::dropIfExists('unit_conversions');

        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['preferred_supplier_id']);
            $table->dropColumn([
                'qr_code', 'subcategory', 'specification', 'color', 'size',
                'material', 'gsm', 'width', 'length', 'weight',
                'alternate_unit', 'conversion_rate', 'rack', 'shelf', 'bin',
                'lot_number', 'serial_number', 'preferred_supplier_id'
            ]);
        });
    }
};
