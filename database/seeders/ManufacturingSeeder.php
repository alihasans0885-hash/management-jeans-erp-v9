<?php

namespace Database\Seeders;

use App\Models\ApprovalRequest;
use App\Models\Bom;
use App\Models\BomItem;
use App\Models\Branch;
use App\Models\GatePass;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\ItAsset;
use App\Models\Machine;
use App\Models\MaintenanceLog;
use App\Models\Organization;
use App\Models\Product;
use App\Models\ProductionMaterialIssue;
use App\Models\ProductionOrder;
use App\Models\QualityInspection;
use App\Models\RequisitionItem;
use App\Models\Setting;
use App\Models\StoreRequisition;
use App\Models\TransportTrip;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ManufacturingSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Update Organization branding to EANS Manufacturing Company Ltd.
        $org = Organization::first();
        if ($org) {
            $org->update([
                'name' => 'EANS Manufacturing Company Ltd.',
                'code' => 'EANS-MFG',
                'email' => 'info@eansmfg.com',
                'phone' => '+880 2 9884521',
                'address' => 'EANS Industrial Park, Joydebpur, Gazipur, Bangladesh',
            ]);
        }

        Setting::set('company_name', 'EANS Manufacturing Company Ltd.');
        Setting::set('company_email', 'info@eansmfg.com');
        Setting::set('company_phone', '+880 2 9884521');
        Setting::set('invoice_footer', 'Thank you for partnering with EANS Manufacturing Company Ltd. - Certified Industrial & Technical Excellence.');

        $branch = Branch::first();
        $admin = User::first();

        // 2. Specialized Manufacturing Warehouses
        $rmStore = Warehouse::firstOrCreate(
            ['code' => 'EANS-RM-01'],
            [
                'organization_id' => $org->id,
                'branch_id' => $branch->id,
                'name' => 'Central Raw Materials Store (eStore)',
                'code' => 'EANS-RM-01',
                'phone' => '+880 1711-200101',
                'address' => 'Building B, Raw Material Inbound Dock, EANS Industrial Park',
                'is_default' => false,
                'is_active' => true,
            ]
        );

        $pkgStore = Warehouse::firstOrCreate(
            ['code' => 'EANS-PKG-02'],
            [
                'organization_id' => $org->id,
                'branch_id' => $branch->id,
                'name' => 'Packaging Materials Store',
                'code' => 'EANS-PKG-02',
                'phone' => '+880 1711-200102',
                'address' => 'Building C, Packaging Depo, EANS Industrial Park',
                'is_default' => false,
                'is_active' => true,
            ]
        );

        $wipStore = Warehouse::firstOrCreate(
            ['code' => 'EANS-WIP-03'],
            [
                'organization_id' => $org->id,
                'branch_id' => $branch->id,
                'name' => 'Factory Floor Assembly Store (WIP)',
                'code' => 'EANS-WIP-03',
                'phone' => '+880 1711-200103',
                'address' => 'Main Production Hall 1, Floor 2',
                'is_default' => false,
                'is_active' => true,
            ]
        );

        $fgWarehouse = Warehouse::firstOrCreate(
            ['code' => 'EANS-FG-04'],
            [
                'organization_id' => $org->id,
                'branch_id' => $branch->id,
                'name' => 'Central Finished Goods Warehouse',
                'code' => 'EANS-FG-04',
                'phone' => '+880 1711-200104',
                'address' => 'Outbound Logistics Center, Gate 2',
                'is_default' => true,
                'is_active' => true,
            ]
        );

        // 3. Raw Materials & Finished Goods Catalog
        $rmIngot = Product::firstOrCreate(
            ['sku' => 'RM-ALUM-001'],
            [
                'organization_id' => $org->id,
                'name' => 'Industrial Aluminum Extrusion Ingot 6063',
                'slug' => 'industrial-aluminum-extrusion-ingot-6063',
                'product_type' => 'raw_material',
                'unit' => 'Kg',
                'cost_price' => 3.80,
                'selling_price' => 5.20,
                'min_stock' => 100,
                'reorder_level' => 150,
                'batch_number' => 'AL-BATCH-2026-01',
                'is_active' => true,
            ]
        );

        $rmCopper = Product::firstOrCreate(
            ['sku' => 'RM-COPR-002'],
            [
                'organization_id' => $org->id,
                'name' => 'Enameled Copper Winding Wire 1.2mm',
                'slug' => 'enameled-copper-winding-wire-1-2mm',
                'product_type' => 'raw_material',
                'unit' => 'Kg',
                'cost_price' => 8.50,
                'selling_price' => 11.00,
                'min_stock' => 50,
                'reorder_level' => 80,
                'batch_number' => 'CU-BATCH-2026-02',
                'is_active' => true,
            ]
        );

        $rmPcb = Product::firstOrCreate(
            ['sku' => 'RM-PCB-003'],
            [
                'organization_id' => $org->id,
                'name' => 'SMD Controller Circuit Board v4.2',
                'slug' => 'smd-controller-circuit-board-v4-2',
                'product_type' => 'raw_material',
                'unit' => 'Pcs',
                'cost_price' => 4.20,
                'selling_price' => 6.00,
                'min_stock' => 200,
                'reorder_level' => 300,
                'batch_number' => 'PCB-BATCH-99',
                'is_active' => true,
            ]
        );

        $rmLed = Product::firstOrCreate(
            ['sku' => 'RM-LED-004'],
            [
                'organization_id' => $org->id,
                'name' => 'High-Lumen Lumileds LED Array 50W',
                'slug' => 'high-lumen-lumileds-led-array-50w',
                'product_type' => 'raw_material',
                'unit' => 'Pcs',
                'cost_price' => 2.90,
                'selling_price' => 4.50,
                'min_stock' => 300,
                'reorder_level' => 500,
                'batch_number' => 'LED-SMD-2026',
                'is_active' => true,
            ]
        );

        $pkgBox = Product::firstOrCreate(
            ['sku' => 'PKG-BOX-005'],
            [
                'organization_id' => $org->id,
                'name' => 'Heavy 5-Ply Corrugated Export Carton',
                'slug' => 'heavy-5-ply-corrugated-export-carton',
                'product_type' => 'packaging',
                'unit' => 'Pcs',
                'cost_price' => 0.85,
                'selling_price' => 1.50,
                'min_stock' => 500,
                'reorder_level' => 800,
                'batch_number' => 'CARTON-PKG-01',
                'is_active' => true,
            ]
        );

        // Finished Products
        $fgPanel = Product::firstOrCreate(
            ['sku' => 'FG-LED-100W'],
            [
                'organization_id' => $org->id,
                'name' => 'EANS Industrial Smart LED Panel 100W Pro',
                'slug' => 'eans-industrial-smart-led-panel-100w-pro',
                'product_type' => 'finished_good',
                'unit' => 'Pcs',
                'cost_price' => 28.50,
                'selling_price' => 49.00,
                'min_stock' => 30,
                'reorder_level' => 50,
                'batch_number' => 'EANS-FG-2026-BATCH-01',
                'is_active' => true,
            ]
        );

        $fgMotor = Product::firstOrCreate(
            ['sku' => 'FG-MTR-5HP'],
            [
                'organization_id' => $org->id,
                'name' => 'EANS Heavy-Duty 3-Phase Induction Motor 5HP',
                'slug' => 'eans-heavy-duty-3-phase-induction-motor-5hp',
                'product_type' => 'finished_good',
                'unit' => 'Units',
                'cost_price' => 145.00,
                'selling_price' => 220.00,
                'min_stock' => 15,
                'reorder_level' => 25,
                'batch_number' => 'MTR-BATCH-2026-X',
                'is_active' => true,
            ]
        );

        // Stock in RM Store
        $rmStockMap = [
            $rmIngot->id => 2500,
            $rmCopper->id => 1800,
            $rmPcb->id => 4500,
            $rmLed->id => 6000,
            $pkgBox->id => 8000,
        ];

        foreach ($rmStockMap as $pId => $qty) {
            Inventory::updateOrCreate(
                ['product_id' => $pId, 'warehouse_id' => $rmStore->id],
                ['quantity' => $qty]
            );
        }

        // Stock in FG Warehouse
        Inventory::updateOrCreate(
            ['product_id' => $fgPanel->id, 'warehouse_id' => $fgWarehouse->id],
            ['quantity' => 180]
        );
        Inventory::updateOrCreate(
            ['product_id' => $fgMotor->id, 'warehouse_id' => $fgWarehouse->id],
            ['quantity' => 45]
        );

        // 4. Standard Bill of Materials (BOM) Recipes
        $bomLed = Bom::firstOrCreate(
            ['bom_no' => 'BOM-EANS-LED100'],
            [
                'product_id' => $fgPanel->id,
                'name' => 'Industrial Smart LED 100W Standard Assembly',
                'version' => '1.2',
                'batch_size' => 100,
                'labor_cost' => 350.00,
                'overhead_cost' => 150.00,
                'notes' => 'Precision robotic soldering followed by manual inspection and potting sealing.',
                'is_active' => true,
            ]
        );

        $bomLedItems = [
            ['product_id' => $rmLed->id, 'quantity' => 200, 'unit' => 'Pcs', 'unit_cost' => 2.90, 'total_cost' => 580.00, 'wastage_percent' => 1.5],
            ['product_id' => $rmPcb->id, 'quantity' => 100, 'unit' => 'Pcs', 'unit_cost' => 4.20, 'total_cost' => 420.00, 'wastage_percent' => 0.5],
            ['product_id' => $rmIngot->id, 'quantity' => 150, 'unit' => 'Kg', 'unit_cost' => 3.80, 'total_cost' => 570.00, 'wastage_percent' => 2.0],
            ['product_id' => $pkgBox->id, 'quantity' => 100, 'unit' => 'Pcs', 'unit_cost' => 0.85, 'total_cost' => 85.00, 'wastage_percent' => 1.0],
        ];

        foreach ($bomLedItems as $item) {
            BomItem::firstOrCreate(
                ['bom_id' => $bomLed->id, 'product_id' => $item['product_id']],
                $item
            );
        }

        $bomMotor = Bom::firstOrCreate(
            ['bom_no' => 'BOM-EANS-MTR5HP'],
            [
                'product_id' => $fgMotor->id,
                'name' => '5HP 3-Phase Induction Motor Cast Iron Series',
                'version' => '2.0',
                'batch_size' => 20,
                'labor_cost' => 600.00,
                'overhead_cost' => 300.00,
                'notes' => 'Copper coil automatic winding and dynamic rotor balancing.',
                'is_active' => true,
            ]
        );

        $bomMotorItems = [
            ['product_id' => $rmCopper->id, 'quantity' => 120, 'unit' => 'Kg', 'unit_cost' => 8.50, 'total_cost' => 1020.00, 'wastage_percent' => 1.0],
            ['product_id' => $rmIngot->id, 'quantity' => 240, 'unit' => 'Kg', 'unit_cost' => 3.80, 'total_cost' => 912.00, 'wastage_percent' => 2.5],
            ['product_id' => $pkgBox->id, 'quantity' => 20, 'unit' => 'Pcs', 'unit_cost' => 0.85, 'total_cost' => 17.00, 'wastage_percent' => 0.0],
        ];

        foreach ($bomMotorItems as $item) {
            BomItem::firstOrCreate(
                ['bom_id' => $bomMotor->id, 'product_id' => $item['product_id']],
                $item
            );
        }

        // 5. Production Work Orders
        // Completed Order
        $orderComp = ProductionOrder::firstOrCreate(
            ['order_no' => 'WO-EANS-2026-001'],
            [
                'bom_id' => $bomLed->id,
                'product_id' => $fgPanel->id,
                'warehouse_id' => $fgWarehouse->id,
                'rm_warehouse_id' => $rmStore->id,
                'target_quantity' => 100,
                'produced_quantity' => 100,
                'scrap_quantity' => 1,
                'planned_start_date' => Carbon::now()->subDays(5)->toDateString(),
                'actual_start_date' => Carbon::now()->subDays(5)->toDateString(),
                'completion_date' => Carbon::now()->subDays(3)->toDateString(),
                'status' => 'completed',
                'total_material_cost' => 1655.00,
                'total_labor_cost' => 350.00,
                'total_overhead_cost' => 150.00,
                'total_production_cost' => 2155.00,
                'unit_cost' => 21.55,
                'assigned_engineer_id' => $admin->id,
                'notes' => 'Batch completed smoothly. Output transferred to Finished Goods Central Warehouse.',
            ]
        );

        // Active Order
        $orderActive = ProductionOrder::firstOrCreate(
            ['order_no' => 'WO-EANS-2026-002'],
            [
                'bom_id' => $bomLed->id,
                'product_id' => $fgPanel->id,
                'warehouse_id' => $fgWarehouse->id,
                'rm_warehouse_id' => $rmStore->id,
                'target_quantity' => 200,
                'produced_quantity' => 0,
                'scrap_quantity' => 0,
                'planned_start_date' => Carbon::now()->subDay()->toDateString(),
                'actual_start_date' => Carbon::now()->subDay()->toDateString(),
                'status' => 'in_production',
                'total_material_cost' => 3310.00,
                'total_labor_cost' => 700.00,
                'total_overhead_cost' => 300.00,
                'total_production_cost' => 4310.00,
                'unit_cost' => 21.55,
                'assigned_engineer_id' => $admin->id,
                'notes' => 'Raw materials requisitioned and issued. Final assembly underway.',
            ]
        );

        // Material issues for Completed Order
        foreach ($bomLedItems as $item) {
            ProductionMaterialIssue::firstOrCreate(
                ['production_order_id' => $orderComp->id, 'product_id' => $item['product_id']],
                [
                    'required_quantity' => $item['quantity'],
                    'issued_quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'total_cost' => $item['total_cost'],
                    'status' => 'issued',
                    'issued_at' => Carbon::now()->subDays(5),
                ]
            );

            ProductionMaterialIssue::firstOrCreate(
                ['production_order_id' => $orderActive->id, 'product_id' => $item['product_id']],
                [
                    'required_quantity' => $item['quantity'] * 2,
                    'issued_quantity' => $item['quantity'] * 2,
                    'unit_cost' => $item['unit_cost'],
                    'total_cost' => $item['total_cost'] * 2,
                    'status' => 'issued',
                    'issued_at' => Carbon::now()->subDay(),
                ]
            );
        }

        // Quality Inspection for completed batch
        QualityInspection::firstOrCreate(
            ['inspection_no' => 'QC-EANS-2026-001'],
            [
                'production_order_id' => $orderComp->id,
                'inspector_id' => $admin->id,
                'inspected_quantity' => 100,
                'passed_quantity' => 99,
                'rejected_quantity' => 1,
                'status' => 'passed',
                'remarks' => 'Batch passed IP65 ingress and luminescence testing with 99% first-pass yield.',
            ]
        );

        // 6. Transport Fleet Vehicles
        $v1 = Vehicle::firstOrCreate(
            ['vehicle_no' => 'DHAKA-METRO-TA-11-8902'],
            [
                'vehicle_type' => 'covered_van',
                'model_name' => 'Isuzu Forward 5-Ton',
                'capacity_tons' => 5.0,
                'fuel_type' => 'diesel',
                'driver_name' => 'Md. Rafiqul Islam',
                'driver_phone' => '+880 1711-409121',
                'driver_license' => 'DL-DK-99210',
                'ownership_type' => 'company_owned',
                'transporter_company' => 'EANS Logistics Fleet',
                'status' => 'on_trip',
            ]
        );

        $v2 = Vehicle::firstOrCreate(
            ['vehicle_no' => 'CHATTA-METRO-UA-14-3321'],
            [
                'vehicle_type' => 'truck_10ton',
                'model_name' => 'Tata Prima 2828',
                'capacity_tons' => 10.0,
                'fuel_type' => 'diesel',
                'driver_name' => 'Kamal Hossain',
                'driver_phone' => '+880 1819-338192',
                'driver_license' => 'DL-CTG-44102',
                'ownership_type' => 'company_owned',
                'transporter_company' => 'EANS Heavy Freight',
                'status' => 'available',
            ]
        );

        $v3 = Vehicle::firstOrCreate(
            ['vehicle_no' => 'DHAKA-METRO-MA-51-7780'],
            [
                'vehicle_type' => 'pickup',
                'model_name' => 'Toyota Hilux Workmate',
                'capacity_tons' => 1.5,
                'fuel_type' => 'cng',
                'driver_name' => 'Anowar Hossain',
                'driver_phone' => '+880 1912-882104',
                'driver_license' => 'DL-DK-88319',
                'ownership_type' => 'company_owned',
                'transporter_company' => 'EANS Express Dispatch',
                'status' => 'available',
            ]
        );

        // 7. Transport Trips & Gate Passes
        $trip1 = TransportTrip::firstOrCreate(
            ['trip_no' => 'TRIP-202611-001'],
            [
                'vehicle_id' => $v1->id,
                'driver_name' => $v1->driver_name,
                'driver_phone' => $v1->driver_phone,
                'from_location' => 'EANS Factory Complex, Joydebpur, Gazipur',
                'to_destination' => 'Chattogram Port Logistics Hub & Export Depot',
                'departure_time' => Carbon::now()->subHours(6),
                'trip_type' => 'delivery_to_customer',
                'fuel_cost' => 180.00,
                'toll_and_charges' => 45.00,
                'driver_allowance' => 50.00,
                'total_trip_cost' => 275.00,
                'distance_km' => 260,
                'status' => 'in_transit',
                'notes' => 'Container load containing 80 units EANS Smart LED Panels.',
            ]
        );

        GatePass::firstOrCreate(
            ['gate_pass_no' => 'GP-20261125-9012'],
            [
                'pass_type' => 'outward_goods',
                'transport_trip_id' => $trip1->id,
                'vehicle_no' => $v1->vehicle_no,
                'driver_name' => $v1->driver_name,
                'destination' => 'Chattogram Export Depot',
                'items_summary' => '80x EANS Industrial Smart LED Panels (Sealed in Container #EANS-CN-88)',
                'security_seal_no' => 'SEAL-EANS-88912',
                'issued_by' => $admin->id,
                'status' => 'cleared_gate',
                'departed_at' => Carbon::now()->subHours(6),
            ]
        );

        $trip2 = TransportTrip::firstOrCreate(
            ['trip_no' => 'TRIP-202611-002'],
            [
                'vehicle_id' => $v3->id,
                'driver_name' => $v3->driver_name,
                'driver_phone' => $v3->driver_phone,
                'from_location' => 'EANS Factory Complex, Joydebpur, Gazipur',
                'to_destination' => 'Tejgaon Commercial Distribution Center, Dhaka',
                'departure_time' => Carbon::now()->subDays(2),
                'actual_arrival' => Carbon::now()->subDays(2)->addHours(4),
                'trip_type' => 'inter_warehouse_transfer',
                'fuel_cost' => 35.00,
                'toll_and_charges' => 10.00,
                'driver_allowance' => 20.00,
                'total_trip_cost' => 65.00,
                'distance_km' => 42,
                'status' => 'completed',
                'notes' => 'Emergency transfer of spare parts and replacement driver units.',
            ]
        );

        GatePass::firstOrCreate(
            ['gate_pass_no' => 'GP-20261123-4102'],
            [
                'pass_type' => 'outward_goods',
                'transport_trip_id' => $trip2->id,
                'vehicle_no' => $v3->vehicle_no,
                'driver_name' => $v3->driver_name,
                'destination' => 'Tejgaon Commercial Distribution Center',
                'items_summary' => 'Spare parts, assembly kits and documentation boxes',
                'issued_by' => $admin->id,
                'status' => 'cleared_gate',
                'departed_at' => Carbon::now()->subDays(2),
            ]
        );

        // 8. Store Requisitions & Central Approvals Hub
        $req1 = StoreRequisition::firstOrCreate(
            ['requisition_no' => 'REQ-202611-001'],
            [
                'department' => 'Production Floor',
                'requester_id' => $admin->id,
                'warehouse_id' => $rmStore->id,
                'request_date' => Carbon::now()->subDays(3)->toDateString(),
                'required_date' => Carbon::now()->subDays(1)->toDateString(),
                'priority' => 'high',
                'purpose' => 'Consumables & components for Batch WO-EANS-2026-002',
                'status' => 'issued',
                'approved_by' => $admin->id,
                'approved_at' => Carbon::now()->subDays(2),
                'issued_by' => $admin->id,
                'issued_at' => Carbon::now()->subDays(1),
                'remarks' => 'Requisition approved and stock dispatched to Line 1.',
            ]
        );

        RequisitionItem::firstOrCreate(
            ['store_requisition_id' => $req1->id, 'product_id' => $rmCopper->id],
            [
                'requested_quantity' => 50,
                'approved_quantity' => 50,
                'issued_quantity' => 50,
                'unit' => 'Kg',
                'notes' => 'Rotor winding coil wire',
            ]
        );

        $req2 = StoreRequisition::firstOrCreate(
            ['requisition_no' => 'REQ-202611-002'],
            [
                'department' => 'Packaging & Finishing',
                'requester_id' => $admin->id,
                'warehouse_id' => $pkgStore->id,
                'request_date' => Carbon::now()->subDay()->toDateString(),
                'required_date' => Carbon::now()->addDays(2)->toDateString(),
                'priority' => 'medium',
                'purpose' => 'Export corrugated cartons for LED panels shipment',
                'status' => 'pending_approval',
                'remarks' => 'Awaiting Store Manager sign-off.',
            ]
        );

        RequisitionItem::firstOrCreate(
            ['store_requisition_id' => $req2->id, 'product_id' => $pkgBox->id],
            [
                'requested_quantity' => 200,
                'approved_quantity' => 200,
                'issued_quantity' => 0,
                'unit' => 'Pcs',
                'notes' => '5-Ply export cartons',
            ]
        );

        ApprovalRequest::firstOrCreate(
            ['reference_no' => $req2->requisition_no],
            [
                'approval_type' => 'requisition',
                'reference_id' => $req2->id,
                'reference_no' => $req2->requisition_no,
                'title' => 'Packaging Store Requisition (200x Cartons)',
                'department' => $req2->department,
                'requester_id' => $admin->id,
                'priority' => 'medium',
                'status' => 'pending',
                'amount' => 170.00,
            ]
        );

        // 9. Plant Machinery & Equipment Register
        $m1 = Machine::firstOrCreate(
            ['machine_code' => 'MCH-CNC-001'],
            [
                'name' => 'HAAS VF-4SS Automated 5-Axis CNC Milling Center',
                'model' => 'VF-4SS Super Speed',
                'serial_no' => 'HAAS-SN-998214',
                'department' => 'Production Floor',
                'location' => 'Main Machining Bay, Line 1',
                'installation_date' => Carbon::now()->subMonths(18)->toDateString(),
                'last_maintenance_date' => Carbon::now()->subMonths(1)->toDateString(),
                'next_maintenance_due' => Carbon::now()->addMonths(2)->toDateString(),
                'status' => 'operational',
                'criticality' => 'critical',
                'specifications' => '12,000 RPM inline direct-drive spindle, 30+1 side-mount tool changer.',
            ]
        );

        $m2 = Machine::firstOrCreate(
            ['machine_code' => 'MCH-HYD-002'],
            [
                'name' => 'Schuler 200-Ton Heavy Hydraulic Stamping Press',
                'model' => 'HP-200T Servo',
                'serial_no' => 'SCH-PRESS-7712',
                'department' => 'Production Floor',
                'location' => 'Stamping & Sheet Metal Hall',
                'installation_date' => Carbon::now()->subMonths(12)->toDateString(),
                'last_maintenance_date' => Carbon::now()->subMonths(2)->toDateString(),
                'next_maintenance_due' => Carbon::now()->addMonth()->toDateString(),
                'status' => 'operational',
                'criticality' => 'high',
                'specifications' => '2000 kN nominal force, PLC automated dual palm safety interlock.',
            ]
        );

        MaintenanceLog::firstOrCreate(
            ['log_no' => 'MNT-202611-001'],
            [
                'machine_id' => $m1->id,
                'maintenance_type' => 'preventive',
                'title' => 'Scheduled 500-Hour Hydraulic Fluid & Spindle Lube Service',
                'description' => 'Replaced main coolant filtration filters and checked axis backlash calibration.',
                'reported_by' => $admin->id,
                'technician_id' => $admin->id,
                'spare_cost' => 120.00,
                'labor_cost' => 150.00,
                'total_cost' => 270.00,
                'status' => 'completed',
                'scheduled_date' => Carbon::now()->subDays(10)->toDateString(),
                'completed_at' => Carbon::now()->subDays(10),
                'action_taken' => 'Spindle runout verified under 0.002mm tolerance.',
            ]
        );

        // 10. Enterprise IT Hardware & Software Asset Register
        $it1 = ItAsset::firstOrCreate(
            ['asset_tag' => 'IT-SVR-001'],
            [
                'name' => 'Dell PowerEdge R750 Enterprise Virtualization Server',
                'category' => 'server',
                'brand' => 'Dell Technologies',
                'model' => 'PowerEdge R750xs',
                'serial_number' => 'SRV-DL-889104',
                'department' => 'IT & Infrastructure',
                'location' => 'Data Center Server Rack 1, Bay A',
                'purchase_date' => Carbon::now()->subMonths(8)->toDateString(),
                'purchase_cost' => 8400.00,
                'warranty_expiry' => Carbon::now()->addMonths(28)->toDateString(),
                'status' => 'in_use',
                'specifications' => '2x Intel Xeon Gold 6330, 256GB ECC DDR4 RAM, 8x 3.84TB NVMe SSD RAID-10.',
            ]
        );

        $it2 = ItAsset::firstOrCreate(
            ['asset_tag' => 'IT-LTP-042'],
            [
                'name' => 'Lenovo ThinkPad P16s Gen 2 Mobile CAD Workstation',
                'category' => 'laptop',
                'brand' => 'Lenovo',
                'model' => 'ThinkPad P16s G2',
                'serial_number' => 'LNV-CAD-440192',
                'assigned_user_id' => $admin->id,
                'department' => 'Product Engineering & CAD',
                'location' => 'Engineering Wing, 2nd Floor',
                'purchase_date' => Carbon::now()->subMonths(4)->toDateString(),
                'purchase_cost' => 2250.00,
                'warranty_expiry' => Carbon::now()->addMonths(32)->toDateString(),
                'status' => 'in_use',
                'specifications' => 'Intel Core i7-1370P, 32GB LPDDR5, 1TB NVMe, NVIDIA RTX A500 4GB.',
            ]
        );

        $it3 = ItAsset::firstOrCreate(
            ['asset_tag' => 'IT-PRN-015'],
            [
                'name' => 'Zebra ZT411 Industrial Thermal Transfer Barcode/RFID Printer',
                'category' => 'printer',
                'brand' => 'Zebra Technologies',
                'model' => 'ZT411 300dpi',
                'serial_number' => 'ZBR-ZT-99410',
                'department' => 'Central eStore & Shipping',
                'location' => 'Inbound Dispatch Desk',
                'purchase_date' => Carbon::now()->subMonths(6)->toDateString(),
                'purchase_cost' => 1450.00,
                'warranty_expiry' => Carbon::now()->addMonths(18)->toDateString(),
                'status' => 'in_use',
                'specifications' => 'Dual USB, Ethernet, Bluetooth 4.1, 14 ips high-speed industrial printing.',
            ]
        );
    }
}
