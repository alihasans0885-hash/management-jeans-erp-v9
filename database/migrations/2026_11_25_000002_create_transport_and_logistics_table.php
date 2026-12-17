<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('vehicle_no')->unique(); // e.g. ঢাকা মেট্রো-ট ১১-৪২২১
            $table->string('vehicle_type', 30)->default('covered_van'); // covered_van, pickup_3t, heavy_truck, trailer, flatbed
            $table->string('model_name')->nullable(); // e.g. Isuzu Forward 5 Ton
            $table->decimal('capacity_tons', 8, 2)->default(3.0);
            $table->string('fuel_type', 20)->default('Diesel'); // Diesel, Octane, CNG, Electric
            $table->string('driver_name')->nullable();
            $table->string('driver_phone')->nullable();
            $table->string('driver_license')->nullable();
            $table->string('ownership_type', 30)->default('company_owned'); // company_owned, rented_third_party
            $table->string('transporter_company')->nullable();
            $table->string('status', 30)->default('available'); // available, on_trip, maintenance, inactive
            $table->decimal('current_meter_reading', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('transport_trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('trip_no')->unique(); // e.g. TRIP-202611-001
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->string('driver_name');
            $table->string('driver_phone')->nullable();
            $table->string('from_location'); // e.g. EANS Central Factory, Gazipur
            $table->string('to_destination'); // e.g. Chittagong Regional Depot / Customer Site
            $table->dateTime('departure_time');
            $table->dateTime('expected_arrival')->nullable();
            $table->dateTime('actual_arrival')->nullable();
            $table->string('trip_type', 30)->default('sales_dispatch'); // sales_dispatch, rm_inbound, factory_transfer
            $table->foreignId('delivery_challan_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('fuel_cost', 15, 2)->default(0);
            $table->decimal('toll_and_charges', 15, 2)->default(0);
            $table->decimal('driver_allowance', 15, 2)->default(0);
            $table->decimal('total_trip_cost', 15, 2)->default(0);
            $table->decimal('distance_km', 8, 2)->default(0);
            $table->string('status', 30)->default('scheduled'); // scheduled, loading, in_transit, delivered, completed, cancelled
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('gate_passes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('gate_pass_no')->unique(); // e.g. GP-OUT-202611-001
            $table->string('pass_type', 30)->default('outward_goods'); // outward_goods, inward_rm, returnable_item
            $table->foreignId('transport_trip_id')->nullable()->constrained()->nullOnDelete();
            $table->string('vehicle_no');
            $table->string('driver_name');
            $table->string('destination')->nullable();
            $table->string('challan_no')->nullable();
            $table->text('items_summary');
            $table->string('security_seal_no')->nullable();
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('security_officer_name')->nullable();
            $table->timestamp('departed_at')->nullable();
            $table->string('status', 30)->default('issued'); // issued, cleared_gate, returned
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gate_passes');
        Schema::dropIfExists('transport_trips');
        Schema::dropIfExists('vehicles');
    }
};
