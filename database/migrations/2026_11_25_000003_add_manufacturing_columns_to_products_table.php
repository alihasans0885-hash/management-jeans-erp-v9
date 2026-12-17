<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_type', 30)->default('finished_good')->after('category_id'); // raw_material, wip, finished_good, packaging, spare_part
            $table->string('batch_number')->nullable()->after('sku');
            $table->date('mfg_date')->nullable()->after('batch_number');
            $table->date('exp_date')->nullable()->after('mfg_date');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['product_type', 'batch_number', 'mfg_date', 'exp_date']);
        });
    }
};
