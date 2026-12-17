<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WashProcess;
use App\Models\DyeProcess;
use App\Models\ColorMaster;
use App\Models\ShadeMaster;
use App\Models\Category;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Inventory;
use App\Models\Machine;
use App\Models\WashRecipe;
use App\Models\WashRecipeStep;
use App\Models\DyeRecipe;
use App\Models\DyeRecipeStep;
use App\Models\User;

class WashAndDyeSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        $wh = Warehouse::where('is_active', true)->first() ?? Warehouse::first();

        // 1. Wash Processes
        $washProcesses = [
            ['name' => 'Normal Wash', 'code' => 'WSH-NRM', 'category' => 'wet_process', 'standard_duration_minutes' => 30, 'standard_temp_celsius' => 40],
            ['name' => 'Rinse Wash', 'code' => 'WSH-RNS', 'category' => 'wet_process', 'standard_duration_minutes' => 20, 'standard_temp_celsius' => 35],
            ['name' => 'Stone Wash', 'code' => 'WSH-STN', 'category' => 'wet_process', 'standard_duration_minutes' => 60, 'standard_temp_celsius' => 50],
            ['name' => 'Enzyme Wash', 'code' => 'WSH-ENZ', 'category' => 'wet_process', 'standard_duration_minutes' => 45, 'standard_temp_celsius' => 55],
            ['name' => 'Bio Wash', 'code' => 'WSH-BIO', 'category' => 'wet_process', 'standard_duration_minutes' => 50, 'standard_temp_celsius' => 50],
            ['name' => 'Bleach Wash', 'code' => 'WSH-BLC', 'category' => 'wet_process', 'standard_duration_minutes' => 40, 'standard_temp_celsius' => 60],
            ['name' => 'Acid Wash', 'code' => 'WSH-ACD', 'category' => 'wet_process', 'standard_duration_minutes' => 45, 'standard_temp_celsius' => 40],
            ['name' => 'Vintage Wash', 'code' => 'WSH-VNT', 'category' => 'special_finish', 'standard_duration_minutes' => 75, 'standard_temp_celsius' => 55],
            ['name' => 'Dirty Wash', 'code' => 'WSH-DRT', 'category' => 'special_finish', 'standard_duration_minutes' => 60, 'standard_temp_celsius' => 50],
            ['name' => 'Tint Wash', 'code' => 'WSH-TNT', 'category' => 'special_finish', 'standard_duration_minutes' => 35, 'standard_temp_celsius' => 45],
            ['name' => 'Softener Wash', 'code' => 'WSH-SFT', 'category' => 'wet_process', 'standard_duration_minutes' => 25, 'standard_temp_celsius' => 35],
            ['name' => 'Silicon Wash', 'code' => 'WSH-SLC', 'category' => 'wet_process', 'standard_duration_minutes' => 30, 'standard_temp_celsius' => 40],
            ['name' => 'PP Spray', 'code' => 'WSH-PPS', 'category' => 'dry_process', 'standard_duration_minutes' => 15, 'standard_temp_celsius' => 25],
            ['name' => 'Whisker', 'code' => 'WSH-WSK', 'category' => 'dry_process', 'standard_duration_minutes' => 10, 'standard_temp_celsius' => 25],
            ['name' => 'Scraping', 'code' => 'WSH-SCP', 'category' => 'dry_process', 'standard_duration_minutes' => 12, 'standard_temp_celsius' => 25],
            ['name' => 'Hand Brush', 'code' => 'WSH-HBR', 'category' => 'dry_process', 'standard_duration_minutes' => 10, 'standard_temp_celsius' => 25],
            ['name' => 'Destroy', 'code' => 'WSH-DST', 'category' => 'dry_process', 'standard_duration_minutes' => 8, 'standard_temp_celsius' => 25],
            ['name' => 'Ozone Wash', 'code' => 'WSH-OZN', 'category' => 'special_finish', 'standard_duration_minutes' => 30, 'standard_temp_celsius' => 25],
        ];

        foreach ($washProcesses as $i => $wp) {
            WashProcess::updateOrCreate(
                ['code' => $wp['code']],
                array_merge($wp, ['sort_order' => $i + 1, 'is_active' => true])
            );
        }

        // 2. Dyeing Processes
        $dyeProcesses = [
            ['name' => 'Garment Dyeing', 'code' => 'DYE-GRM', 'dye_class' => 'reactive', 'standard_duration_minutes' => 70, 'standard_temp_celsius' => 60],
            ['name' => 'Indigo Dyeing', 'code' => 'DYE-IND', 'dye_class' => 'indigo', 'standard_duration_minutes' => 90, 'standard_temp_celsius' => 40],
            ['name' => 'Reactive Dyeing', 'code' => 'DYE-RCT', 'dye_class' => 'reactive', 'standard_duration_minutes' => 65, 'standard_temp_celsius' => 60],
            ['name' => 'Pigment Dyeing', 'code' => 'DYE-PGM', 'dye_class' => 'pigment', 'standard_duration_minutes' => 50, 'standard_temp_celsius' => 50],
            ['name' => 'Sulphur Dyeing', 'code' => 'DYE-SLP', 'dye_class' => 'sulphur', 'standard_duration_minutes' => 80, 'standard_temp_celsius' => 80],
            ['name' => 'Direct Dyeing', 'code' => 'DYE-DIR', 'dye_class' => 'direct', 'standard_duration_minutes' => 55, 'standard_temp_celsius' => 70],
            ['name' => 'Over Dyeing', 'code' => 'DYE-OVR', 'dye_class' => 'reactive', 'standard_duration_minutes' => 60, 'standard_temp_celsius' => 60],
            ['name' => 'Tint Dyeing', 'code' => 'DYE-TNT', 'dye_class' => 'direct', 'standard_duration_minutes' => 35, 'standard_temp_celsius' => 45],
            ['name' => 'Dip Dyeing', 'code' => 'DYE-DIP', 'dye_class' => 'reactive', 'standard_duration_minutes' => 40, 'standard_temp_celsius' => 50],
        ];

        foreach ($dyeProcesses as $i => $dp) {
            DyeProcess::updateOrCreate(
                ['code' => $dp['code']],
                array_merge($dp, ['sort_order' => $i + 1, 'is_active' => true])
            );
        }

        // 3. Color & Shade Master
        $colors = [
            ['name' => 'Deep Indigo', 'code' => 'CLR-IND-01', 'hex_code' => '#1A237E', 'pantone_ref' => '19-4027 TCX'],
            ['name' => 'Vintage Ocean Blue', 'code' => 'CLR-OCN-02', 'hex_code' => '#1E88E5', 'pantone_ref' => '18-4244 TCX'],
            ['name' => 'Carbon Black', 'code' => 'CLR-BLK-03', 'hex_code' => '#212121', 'pantone_ref' => '19-4008 TCX'],
            ['name' => 'Washed Olive Green', 'code' => 'CLR-OLV-04', 'hex_code' => '#558B2F', 'pantone_ref' => '18-0527 TCX'],
            ['name' => 'Khaki Tan', 'code' => 'CLR-KHK-05', 'hex_code' => '#C5A059', 'pantone_ref' => '16-1126 TCX'],
        ];

        foreach ($colors as $c) {
            $color = ColorMaster::updateOrCreate(
                ['code' => $c['code']],
                $c
            );

            ShadeMaster::updateOrCreate(
                ['shade_code' => $c['code'] . '-SH-A'],
                [
                    'color_id' => $color->id,
                    'shade_name' => $c['name'] . ' (Shade A - Light Wash)',
                    'lab_dip_no' => 'LD-' . rand(1000, 9999),
                    'approval_status' => 'approved',
                    'dye_type' => 'Standard Production',
                ]
            );

            ShadeMaster::updateOrCreate(
                ['shade_code' => $c['code'] . '-SH-B'],
                [
                    'color_id' => $color->id,
                    'shade_name' => $c['name'] . ' (Shade B - Medium Wash)',
                    'lab_dip_no' => 'LD-' . rand(1000, 9999),
                    'approval_status' => 'approved',
                    'dye_type' => 'Standard Production',
                ]
            );
        }

        // 4. Washing & Dyeing Chemicals Category in Central Item Master
        $chemCat = Category::firstOrCreate(
            ['slug' => 'washing-dyeing-chemicals'],
            ['name' => 'Washing & Dyeing Chemicals', 'item_type' => 'raw_material', 'is_active' => true]
        );

        $chemicals = [
            ['name' => 'Cellulase Bio-Enzyme Neutral Powder', 'sku' => 'CHM-ENZ-01', 'unit' => 'KG', 'cost' => 6.50, 'barcode' => '890300100001'],
            ['name' => 'Non-Ionic Detergent & Wetting Agent', 'sku' => 'CHM-DET-02', 'unit' => 'KG', 'cost' => 2.80, 'barcode' => '890300100002'],
            ['name' => 'Desizing Amylase Enzyme Liquid', 'sku' => 'CHM-DSZ-03', 'unit' => 'KG', 'cost' => 3.20, 'barcode' => '890300100003'],
            ['name' => 'Potassium Permanganate (PP) Crystal', 'sku' => 'CHM-PPR-04', 'unit' => 'KG', 'cost' => 4.50, 'barcode' => '890300100004'],
            ['name' => 'Hydrogen Peroxide 50% Technical Grade', 'sku' => 'CHM-H2O2-05', 'unit' => 'KG', 'cost' => 1.80, 'barcode' => '890300100005'],
            ['name' => 'Sodium Metabisulfite Neutralizer', 'sku' => 'CHM-MBS-06', 'unit' => 'KG', 'cost' => 1.60, 'barcode' => '890300100006'],
            ['name' => 'Cationic Softener Flakes', 'sku' => 'CHM-SFT-07', 'unit' => 'KG', 'cost' => 2.40, 'barcode' => '890300100007'],
            ['name' => 'Micro-Emulsion Amino Silicon Softener', 'sku' => 'CHM-SLC-08', 'unit' => 'KG', 'cost' => 4.80, 'barcode' => '890300100008'],
            ['name' => 'Anti-Back Staining Polymer Agent', 'sku' => 'CHM-ABS-09', 'unit' => 'KG', 'cost' => 3.90, 'barcode' => '890300100009'],
            ['name' => 'Acetic Acid 99% Glacial', 'sku' => 'CHM-ACT-10', 'unit' => 'KG', 'cost' => 1.40, 'barcode' => '890300100010'],
            ['name' => 'Pure Volcanic Pumice Stone (Medium 2-4cm)', 'sku' => 'CHM-PMC-11', 'unit' => 'KG', 'cost' => 0.85, 'barcode' => '890300100011'],
            ['name' => 'Reactive Blue Dye Powder (Navy Blue)', 'sku' => 'DYE-RCT-01', 'unit' => 'KG', 'cost' => 12.50, 'barcode' => '890300100012'],
            ['name' => 'Sulphur Black Dye Liquid 100%', 'sku' => 'DYE-SLP-02', 'unit' => 'KG', 'cost' => 8.20, 'barcode' => '890300100013'],
        ];

        foreach ($chemicals as $c) {
            $product = Product::updateOrCreate(
                ['sku' => $c['sku']],
                [
                    'category_id' => $chemCat->id,
                    'name' => $c['name'],
                    'slug' => \Illuminate\Support\Str::slug($c['name']) . '-' . rand(100, 999),
                    'barcode' => $c['barcode'],
                    'cost_price' => $c['cost'],
                    'selling_price' => $c['cost'] * 1.25,
                    'unit' => $c['unit'],
                    'reorder_level' => 50,
                    'is_active' => true,
                    'description' => "Industrial Grade Denim Washing Chemical / Dye",
                ]
            );

            // Seed initial stock in central warehouse
            if ($wh) {
                Inventory::updateOrCreate(
                    ['warehouse_id' => $wh->id, 'product_id' => $product->id],
                    ['quantity' => 1500]
                );
            }
        }

        // 5. Washing & Dyeing Industrial Machines
        $machines = [
            ['machine_code' => 'WSH-MCH-01', 'name' => 'Belly Washing Machine 250KG (Front Load)', 'department' => 'washing', 'location' => 'Washing Plant Bay A', 'status' => 'operational'],
            ['machine_code' => 'WSH-MCH-02', 'name' => 'Tonello Washing Machine 350KG (High Speed)', 'department' => 'washing', 'location' => 'Washing Plant Bay A', 'status' => 'operational'],
            ['machine_code' => 'DYE-MCH-01', 'name' => 'Garment Dyeing Machine 200KG (Sample to Bulk)', 'department' => 'dyeing', 'location' => 'Dyeing Plant Unit 1', 'status' => 'operational'],
            ['machine_code' => 'DYE-MCH-02', 'name' => 'Sclavos Soft-Flow Dyeing Machine 400KG', 'department' => 'dyeing', 'location' => 'Dyeing Plant Unit 2', 'status' => 'operational'],
            ['machine_code' => 'DRY-MCH-01', 'name' => 'Steam Tumbler Dryer 150KG', 'department' => 'washing', 'location' => 'Finishing Bay', 'status' => 'operational'],
        ];

        foreach ($machines as $m) {
            Machine::updateOrCreate(
                ['machine_code' => $m['machine_code']],
                $m
            );
        }

        // 6. Pre-configure Standard Wash Recipe
        $enzymeProcess = WashProcess::where('code', 'WSH-ENZ')->first();
        $wshMch = Machine::where('machine_code', 'WSH-MCH-01')->first();
        $enzymeChem = Product::where('sku', 'CHM-ENZ-01')->first();
        $desizeChem = Product::where('sku', 'CHM-DSZ-03')->first();
        $softenerChem = Product::where('sku', 'CHM-SFT-07')->first();

        $washRecipe = WashRecipe::updateOrCreate(
            ['recipe_code' => 'RCP-WSH-ENZ-STD'],
            [
                'recipe_name' => 'Standard Vintage Enzyme Wash Recipe (100KG)',
                'wash_process_id' => $enzymeProcess?->id,
                'wash_type' => 'Enzyme Wash',
                'buyer' => 'Levi Strauss & Co.',
                'style' => '501 Slim Fit Vintage Denim',
                'garment_type' => 'Denim Pants',
                'standard_batch_weight_kg' => 100,
                'water_ratio' => 10,
                'machine_id' => $wshMch?->id,
                'version' => 1,
                'status' => 'approved',
                'created_by' => $admin?->id,
                'approved_by' => $admin?->id,
                'technical_notes' => 'Follow standard pH 4.5-5.5 at 55C. Neutralize thoroughly with sodium metabisulfite before softening.',
            ]
        );

        if ($desizeChem) {
            WashRecipeStep::updateOrCreate(
                ['wash_recipe_id' => $washRecipe->id, 'step_number' => 1],
                [
                    'step_name' => 'Amylase Desizing',
                    'product_id' => $desizeChem->id,
                    'chemical_dose_gl' => 1.5,
                    'dose_type' => 'g_l',
                    'water_volume_liters' => 1000,
                    'temperature_celsius' => 50,
                    'duration_minutes' => 15,
                    'ph_level' => 6.5,
                    'drum_rpm' => 30,
                    'process_notes' => 'Drain and rinse with cold water twice',
                ]
            );
        }

        if ($enzymeChem) {
            WashRecipeStep::updateOrCreate(
                ['wash_recipe_id' => $washRecipe->id, 'step_number' => 2],
                [
                    'step_name' => 'Bio-Polishing Enzyme Wash',
                    'product_id' => $enzymeChem->id,
                    'chemical_dose_gl' => 2.0,
                    'dose_type' => 'g_l',
                    'water_volume_liters' => 1000,
                    'temperature_celsius' => 55,
                    'duration_minutes' => 45,
                    'ph_level' => 5.0,
                    'drum_rpm' => 28,
                    'process_notes' => 'Inspect shade abrasion after 35 mins',
                ]
            );
        }

        if ($softenerChem) {
            WashRecipeStep::updateOrCreate(
                ['wash_recipe_id' => $washRecipe->id, 'step_number' => 3],
                [
                    'step_name' => 'Softener Bath',
                    'product_id' => $softenerChem->id,
                    'chemical_dose_gl' => 2.5,
                    'dose_type' => 'g_l',
                    'water_volume_liters' => 1000,
                    'temperature_celsius' => 35,
                    'duration_minutes' => 20,
                    'ph_level' => 6.0,
                    'drum_rpm' => 26,
                    'process_notes' => 'Final softening bath for soft vintage hand feel',
                ]
            );
        }

        // 7. Pre-configure Standard Dye Recipe
        $reactiveProcess = DyeProcess::where('code', 'DYE-RCT')->first();
        $indigoColor = ColorMaster::where('code', 'CLR-IND-01')->first();
        $indigoShade = ShadeMaster::where('color_id', $indigoColor?->id)->first();
        $dyeMch = Machine::where('machine_code', 'DYE-MCH-01')->first();
        $reactiveDye = Product::where('sku', 'DYE-RCT-01')->first();

        $dyeRecipe = DyeRecipe::updateOrCreate(
            ['recipe_code' => 'RCP-DYE-RCT-IND'],
            [
                'recipe_name' => 'Deep Indigo Reactive Garment Dyeing Recipe',
                'dye_process_id' => $reactiveProcess?->id,
                'color_id' => $indigoColor?->id,
                'shade_id' => $indigoShade?->id,
                'buyer' => 'Tommy Hilfiger',
                'style' => 'Overdye Jacket 2026',
                'standard_batch_weight_kg' => 100,
                'liquor_ratio' => 8,
                'machine_id' => $dyeMch?->id,
                'version' => 1,
                'status' => 'approved',
                'created_by' => $admin?->id,
                'approved_by' => $admin?->id,
                'technical_notes' => 'Maintain 60C for 45 mins. Ensure gradual salt addition over 20 mins to prevent un-level dyeing.',
            ]
        );

        if ($reactiveDye) {
            DyeRecipeStep::updateOrCreate(
                ['dye_recipe_id' => $dyeRecipe->id, 'step_number' => 1],
                [
                    'step_name' => 'Reactive Dye Exhaustion & Fixation',
                    'product_id' => $reactiveDye->id,
                    'chemical_dose_gl' => 3.5,
                    'dose_type' => 'owg_percent',
                    'water_volume_liters' => 800,
                    'temperature_celsius' => 60,
                    'duration_minutes' => 60,
                    'ph_level' => 10.5,
                    'process_notes' => 'Add Glauber salt in 2 steps, then soda ash at 60C',
                ]
            );
        }
    }
}
