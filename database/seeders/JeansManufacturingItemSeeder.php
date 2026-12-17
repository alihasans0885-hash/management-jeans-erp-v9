<?php

namespace Database\Seeders;

use App\Models\Box;
use App\Models\BoxItem;
use App\Models\Category;
use App\Models\FabricRoll;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\Organization;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\UnitConversion;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JeansManufacturingItemSeeder extends Seeder
{
    public function run(): void
    {
        $org = Organization::first();
        $rmWarehouse = Warehouse::where('name', 'like', '%Raw Materials%')->first() ?? Warehouse::first();
        $pkgWarehouse = Warehouse::where('name', 'like', '%Packaging%')->first() ?? $rmWarehouse;
        $supplier = Supplier::first();

        // 1. The 14 Comprehensive Jeans Item Categories
        $categoriesData = [
            ['name' => 'Denim & Fabric', 'slug' => 'denim-fabric', 'color' => '#1E3A8A', 'desc' => 'Raw denim rolls, stretch fabrics, pocketing, twill & linings'],
            ['name' => 'Zipper', 'slug' => 'zipper', 'color' => '#D97706', 'desc' => 'Metal, brass, YKK, antique finish jeans zippers & sliders'],
            ['name' => 'Buttons & Metal Hardware', 'slug' => 'buttons-metal-hardware', 'color' => '#4B5563', 'desc' => 'Tack buttons, shank buttons, copper rivets & burrs'],
            ['name' => 'Thread & Sewing Materials', 'slug' => 'thread-sewing-materials', 'color' => '#059669', 'desc' => 'Spun poly, heavy duty topstitch thread, overlock & chainstitch'],
            ['name' => 'Labels & Branding', 'slug' => 'labels-branding', 'color' => '#7C3AED', 'desc' => 'Leather back patches, woven main labels, wash care & size tags'],
            ['name' => 'Pocket Materials', 'slug' => 'pocket-materials', 'color' => '#2563EB', 'desc' => 'Pocketing twill, coin pocket linings & decorative pocket embroidery'],
            ['name' => 'Waistband & Belt Accessories', 'slug' => 'waistband-belt-accessories', 'color' => '#0D9488', 'desc' => 'Belt loop fabric, waistband fusible interlining, elastic tapes'],
            ['name' => 'Trims & Garment Accessories', 'slug' => 'trims-garment-accessories', 'color' => '#EA580C', 'desc' => 'Drawstrings, eyelets, twill tapes, bias bindings & buckles'],
            ['name' => 'Packaging Materials', 'slug' => 'packaging-materials', 'color' => '#65A30D', 'desc' => 'Export 7-ply cartons, individual jeans poly bags, carton tapes'],
            ['name' => 'Washing & Finishing Materials', 'slug' => 'washing-finishing-materials', 'color' => '#0284C7', 'desc' => 'Cellulase enzymes, pumice stones, bleaching agents, silicone softeners'],
            ['name' => 'Cutting Materials', 'slug' => 'cutting-materials', 'color' => '#DC2626', 'desc' => 'Eastman cutting knives, marker paper, tailoring chalks, bundle cards'],
            ['name' => 'Sewing Machine Accessories', 'slug' => 'sewing-machine-accessories', 'color' => '#64748B', 'desc' => 'Organ DBx1 needles, bobbin cases, heavy-duty feed dogs & looper parts'],
            ['name' => 'Maintenance & Factory Spare Parts', 'slug' => 'maintenance-factory-spare-parts', 'color' => '#475569', 'desc' => 'V-belts, pneumatic cylinders, air fittings, motor switches & bearings'],
            ['name' => 'IT & Office Assets', 'slug' => 'it-office-assets', 'color' => '#334155', 'desc' => 'Zebra barcode printers, USB laser scanners, network switches & UPS'],
        ];

        $categories = [];
        foreach ($categoriesData as $c) {
            $categories[$c['name']] = Category::firstOrCreate(
                ['slug' => $c['slug']],
                [
                    'organization_id' => $org?->id,
                    'name' => $c['name'],
                    'color' => $c['color'],
                    'description' => $c['desc'],
                    'is_active' => true,
                ]
            );
        }

        // 2. Comprehensive Jeans Product & Accessory Master Catalog
        $items = [
            // A. DENIM & FABRIC
            [
                'name' => '12.5 oz Ring Spun Stretch Denim Fabric',
                'sku' => 'FAB-DNM-STR-125',
                'barcode' => '890124001001',
                'category' => 'Denim & Fabric',
                'subcategory' => 'Stretch Denim',
                'product_type' => 'raw_material',
                'color' => 'Deep Indigo Dark Cast',
                'gsm' => '12.5 oz / 420 GSM',
                'width' => '58/60 Inch',
                'material' => '98% Cotton 2% Spandex',
                'unit' => 'Yard',
                'alternate_unit' => 'Roll',
                'conversion_rate' => 100, // 1 Roll = 100 Yards
                'cost_price' => 3.85,
                'selling_price' => 5.20,
                'min_stock' => 500,
                'reorder_level' => 1000,
                'rack' => 'Rack-A',
                'shelf' => 'Shelf-01',
                'bin' => 'Bin-101',
                'lot_number' => 'LOT-2026-DNM-A',
                'batch_number' => 'BAT-9941',
                'initial_stock' => 3500,
            ],
            [
                'name' => '14.0 oz Heavyweight 100% Cotton Raw Denim',
                'sku' => 'FAB-DNM-RAW-140',
                'barcode' => '890124001002',
                'category' => 'Denim & Fabric',
                'subcategory' => 'Non-Stretch Denim',
                'product_type' => 'raw_material',
                'color' => 'Rigid Raw Indigo',
                'gsm' => '14.0 oz / 475 GSM',
                'width' => '58/60 Inch',
                'material' => '100% Cotton 3/1 Right Hand Twill',
                'unit' => 'Yard',
                'alternate_unit' => 'Roll',
                'conversion_rate' => 90,
                'cost_price' => 4.20,
                'selling_price' => 5.90,
                'min_stock' => 400,
                'reorder_level' => 800,
                'rack' => 'Rack-A',
                'shelf' => 'Shelf-02',
                'bin' => 'Bin-102',
                'lot_number' => 'LOT-2026-DNM-B',
                'batch_number' => 'BAT-9942',
                'initial_stock' => 2400,
            ],
            [
                'name' => 'Cotton Twill Pocketing Fabric (TC 65/35)',
                'sku' => 'FAB-TC-PCK-001',
                'barcode' => '890124001003',
                'category' => 'Pocket Materials',
                'subcategory' => 'Pocketing Fabric',
                'product_type' => 'raw_material',
                'color' => 'Bleached Off-White',
                'gsm' => '130 GSM',
                'width' => '44 Inch',
                'material' => '65% Polyester 35% Cotton',
                'unit' => 'Yard',
                'alternate_unit' => 'Roll',
                'conversion_rate' => 120,
                'cost_price' => 1.15,
                'selling_price' => 1.65,
                'min_stock' => 600,
                'reorder_level' => 1200,
                'rack' => 'Rack-A',
                'shelf' => 'Shelf-03',
                'bin' => 'Bin-103',
                'lot_number' => 'LOT-2026-PCK',
                'batch_number' => 'BAT-9943',
                'initial_stock' => 4000,
            ],

            // B. ZIPPER
            [
                'name' => '#5 Brass Metal Jeans Zipper (YKK Style - 12cm)',
                'sku' => 'ZIP-BRS-5-12CM',
                'barcode' => '890124002001',
                'category' => 'Zipper',
                'subcategory' => 'Brass Zipper',
                'product_type' => 'raw_material',
                'color' => 'Antique Brass with Denim Tape',
                'size' => '12 cm (4.75 inch)',
                'material' => 'Solid Brass Teeth with Polyester Tape',
                'unit' => 'Pcs',
                'alternate_unit' => 'Box',
                'conversion_rate' => 500, // 1 Box = 500 Pcs
                'cost_price' => 0.28,
                'selling_price' => 0.45,
                'min_stock' => 1000,
                'reorder_level' => 2500,
                'rack' => 'Rack-B',
                'shelf' => 'Shelf-01',
                'bin' => 'Bin-201',
                'lot_number' => 'LOT-ZIP-2026',
                'batch_number' => 'BAT-8812',
                'initial_stock' => 6500,
            ],
            [
                'name' => '#4.5 Gunmetal Jeans Fly Zipper (15cm)',
                'sku' => 'ZIP-GNM-45-15CM',
                'barcode' => '890124002002',
                'category' => 'Zipper',
                'subcategory' => 'Metal Zipper',
                'product_type' => 'raw_material',
                'color' => 'Gunmetal Grey',
                'size' => '15 cm',
                'material' => 'Zinc Alloy Teeth with Reinforced Tape',
                'unit' => 'Pcs',
                'alternate_unit' => 'Box',
                'conversion_rate' => 500,
                'cost_price' => 0.32,
                'selling_price' => 0.50,
                'min_stock' => 800,
                'reorder_level' => 2000,
                'rack' => 'Rack-B',
                'shelf' => 'Shelf-02',
                'bin' => 'Bin-202',
                'lot_number' => 'LOT-ZIP-GNM',
                'batch_number' => 'BAT-8813',
                'initial_stock' => 4500,
            ],

            // C. BUTTONS & METAL HARDWARE
            [
                'name' => '17mm Antique Copper Jeans Shank Tack Button',
                'sku' => 'BTN-TCK-CU-17MM',
                'barcode' => '890124003001',
                'category' => 'Buttons & Metal Hardware',
                'subcategory' => 'Jeans Button',
                'product_type' => 'raw_material',
                'color' => 'Antique Copper Finish',
                'size' => '17 mm (27 Ligne)',
                'material' => 'Solid Brass Cap with Aluminum Tack',
                'unit' => 'Pcs',
                'alternate_unit' => 'Box',
                'conversion_rate' => 1000, // 1 Box = 1000 Pcs
                'cost_price' => 0.08,
                'selling_price' => 0.14,
                'min_stock' => 2000,
                'reorder_level' => 5000,
                'rack' => 'Rack-C',
                'shelf' => 'Shelf-01',
                'bin' => 'Bin-301',
                'lot_number' => 'LOT-BTN-COP',
                'batch_number' => 'BAT-7721',
                'initial_stock' => 12000,
            ],
            [
                'name' => '9.5mm Round Pocket Rivet with Burr (Antique Brass)',
                'sku' => 'RVT-AB-95MM',
                'barcode' => '890124003002',
                'category' => 'Buttons & Metal Hardware',
                'subcategory' => 'Copper Rivet',
                'product_type' => 'raw_material',
                'color' => 'Antique Brass',
                'size' => '9.5 mm Diameter',
                'material' => 'Copper / Brass Alloy',
                'unit' => 'Pcs',
                'alternate_unit' => 'Box',
                'conversion_rate' => 2000, // 1 Box = 2000 Pcs
                'cost_price' => 0.035,
                'selling_price' => 0.065,
                'min_stock' => 5000,
                'reorder_level' => 12000,
                'rack' => 'Rack-C',
                'shelf' => 'Shelf-02',
                'bin' => 'Bin-302',
                'lot_number' => 'LOT-RVT-2026',
                'batch_number' => 'BAT-7722',
                'initial_stock' => 28000,
            ],

            // D. THREAD & SEWING MATERIALS
            [
                'name' => 'Astra Poly/Poly Core-Spun Heavy Topstitch Thread',
                'sku' => 'THD-TOP-GOLD-20',
                'barcode' => '890124004001',
                'category' => 'Thread & Sewing Materials',
                'subcategory' => 'Denim Thread',
                'product_type' => 'raw_material',
                'color' => 'Golden Brown / Tobacco Yellow',
                'size' => 'Ticket 20 / Tex 135',
                'material' => 'Polyester Filament Core Spun',
                'unit' => 'Cone',
                'alternate_unit' => 'Box',
                'conversion_rate' => 24, // 1 Box = 24 Cones
                'cost_price' => 4.50,
                'selling_price' => 6.20,
                'min_stock' => 30,
                'reorder_level' => 80,
                'rack' => 'Rack-D',
                'shelf' => 'Shelf-01',
                'bin' => 'Bin-401',
                'lot_number' => 'LOT-THD-GOLD',
                'batch_number' => 'BAT-6611',
                'initial_stock' => 220,
            ],
            [
                'name' => 'High-Tenacity Overlock & Seaming Thread (Navy)',
                'sku' => 'THD-OVL-NAVY-40',
                'barcode' => '890124004002',
                'category' => 'Thread & Sewing Materials',
                'subcategory' => 'Overlock Thread',
                'product_type' => 'raw_material',
                'color' => 'Indigo Navy Blue',
                'size' => 'Ticket 40 / Tex 75',
                'material' => '100% Spun Polyester',
                'unit' => 'Cone',
                'alternate_unit' => 'Box',
                'conversion_rate' => 30,
                'cost_price' => 3.20,
                'selling_price' => 4.60,
                'min_stock' => 40,
                'reorder_level' => 100,
                'rack' => 'Rack-D',
                'shelf' => 'Shelf-02',
                'bin' => 'Bin-402',
                'lot_number' => 'LOT-THD-NAVY',
                'batch_number' => 'BAT-6612',
                'initial_stock' => 310,
            ],

            // E. LABELS & BRANDING
            [
                'name' => 'Genuine Embossed Leather Back Waistband Patch',
                'sku' => 'LBL-LTH-PTCH-01',
                'barcode' => '890124005001',
                'category' => 'Labels & Branding',
                'subcategory' => 'Leather Patch',
                'product_type' => 'raw_material',
                'color' => 'Vintage Cognac Brown',
                'size' => '75 x 50 mm',
                'material' => '100% Genuine Bovine Cowhide Leather',
                'unit' => 'Pcs',
                'alternate_unit' => 'Pack',
                'conversion_rate' => 250, // 1 Pack = 250 Pcs
                'cost_price' => 0.45,
                'selling_price' => 0.75,
                'min_stock' => 1000,
                'reorder_level' => 2500,
                'rack' => 'Rack-E',
                'shelf' => 'Shelf-01',
                'bin' => 'Bin-501',
                'lot_number' => 'LOT-LBL-LTH',
                'batch_number' => 'BAT-5511',
                'initial_stock' => 5400,
            ],
            [
                'name' => 'Damask Woven Main Brand Label with Cut & Fold',
                'sku' => 'LBL-WVN-MAIN-01',
                'barcode' => '890124005002',
                'category' => 'Labels & Branding',
                'subcategory' => 'Woven Label',
                'product_type' => 'raw_material',
                'color' => 'Off-White on Navy Base',
                'size' => '60 x 25 mm',
                'material' => 'High-Density Damask Polyester Yarn',
                'unit' => 'Pcs',
                'alternate_unit' => 'Pack',
                'conversion_rate' => 1000,
                'cost_price' => 0.05,
                'selling_price' => 0.09,
                'min_stock' => 2000,
                'reorder_level' => 6000,
                'rack' => 'Rack-E',
                'shelf' => 'Shelf-02',
                'bin' => 'Bin-502',
                'lot_number' => 'LOT-LBL-WVN',
                'batch_number' => 'BAT-5512',
                'initial_stock' => 15000,
            ],
            [
                'name' => 'Satin Wash & Care Label (Printed Multi-Language)',
                'sku' => 'LBL-STN-CARE-01',
                'barcode' => '890124005003',
                'category' => 'Labels & Branding',
                'subcategory' => 'Wash Care Label',
                'product_type' => 'raw_material',
                'color' => 'White Ribbon with Black Ink',
                'size' => '30 x 70 mm',
                'material' => 'Silky Poly Satin with Sealed Edge',
                'unit' => 'Pcs',
                'alternate_unit' => 'Roll',
                'conversion_rate' => 1000,
                'cost_price' => 0.03,
                'selling_price' => 0.06,
                'min_stock' => 2000,
                'reorder_level' => 5000,
                'rack' => 'Rack-E',
                'shelf' => 'Shelf-03',
                'bin' => 'Bin-503',
                'lot_number' => 'LOT-LBL-CARE',
                'batch_number' => 'BAT-5513',
                'initial_stock' => 18000,
            ],

            // I. PACKAGING MATERIALS
            [
                'name' => 'Export 7-Ply Heavy Corrugated Carton (60x40x35cm)',
                'sku' => 'PKG-CTN-7PLY-01',
                'barcode' => '890124009001',
                'category' => 'Packaging Materials',
                'subcategory' => 'Export Carton',
                'product_type' => 'packaging',
                'color' => 'Kraft Natural Brown',
                'size' => '600 x 400 x 350 mm',
                'material' => '7-Ply BC Flute Virgin Kraft Paperboard',
                'unit' => 'Pcs',
                'alternate_unit' => 'Bundle',
                'conversion_rate' => 20, // 1 Bundle = 20 Cartons
                'cost_price' => 1.85,
                'selling_price' => 2.45,
                'min_stock' => 150,
                'reorder_level' => 400,
                'rack' => 'Warehouse-Pkg',
                'shelf' => 'Bay-01',
                'bin' => 'Floor-P01',
                'lot_number' => 'LOT-CTN-2026',
                'batch_number' => 'BAT-4411',
                'initial_stock' => 850,
            ],
            [
                'name' => 'Self-Adhesive Resealable Polybag for Jeans',
                'sku' => 'PKG-PLY-RES-01',
                'barcode' => '890124009002',
                'category' => 'Packaging Materials',
                'subcategory' => 'Poly Bag',
                'product_type' => 'packaging',
                'color' => 'Ultra Clear Transparent with Air Hole',
                'size' => '350 x 450 + 50 mm Flap',
                'material' => 'LDPE 45 Micron Recyclable',
                'unit' => 'Pcs',
                'alternate_unit' => 'Box',
                'conversion_rate' => 1000,
                'cost_price' => 0.04,
                'selling_price' => 0.07,
                'min_stock' => 2000,
                'reorder_level' => 5000,
                'rack' => 'Warehouse-Pkg',
                'shelf' => 'Bay-02',
                'bin' => 'Shelf-P02',
                'lot_number' => 'LOT-PLY-2026',
                'batch_number' => 'BAT-4412',
                'initial_stock' => 16000,
            ],

            // J. WASHING & FINISHING MATERIALS
            [
                'name' => 'Bio-Polishing Neutral Cellulase Enzyme (Denim Wash)',
                'sku' => 'CHM-ENZ-CEL-25K',
                'barcode' => '890124010001',
                'category' => 'Washing & Finishing Materials',
                'subcategory' => 'Enzyme',
                'product_type' => 'raw_material',
                'color' => 'Amber Liquid Concentration',
                'size' => '25 KG Drum',
                'material' => 'Enzymatic Bio-Catalyst',
                'unit' => 'KG',
                'alternate_unit' => 'Drum',
                'conversion_rate' => 25,
                'cost_price' => 4.80,
                'selling_price' => 6.50,
                'min_stock' => 100,
                'reorder_level' => 250,
                'rack' => 'Chemical-Store',
                'shelf' => 'Shed-01',
                'bin' => 'Drum-01',
                'lot_number' => 'LOT-CHM-ENZ',
                'batch_number' => 'BAT-3311',
                'initial_stock' => 600,
            ],
            [
                'name' => 'Imported Volcanic Pumice Stone for Stone Wash',
                'sku' => 'CHM-PUM-STN-25K',
                'barcode' => '890124010002',
                'category' => 'Washing & Finishing Materials',
                'subcategory' => 'Pumice Stone',
                'product_type' => 'raw_material',
                'color' => 'Porous Light Grey Stone',
                'size' => 'Medium Grade 3-5 cm',
                'material' => 'Natural Volcanic Lava Pumice',
                'unit' => 'KG',
                'alternate_unit' => 'Sack',
                'conversion_rate' => 25,
                'cost_price' => 0.65,
                'selling_price' => 0.95,
                'min_stock' => 500,
                'reorder_level' => 1000,
                'rack' => 'Chemical-Store',
                'shelf' => 'Shed-02',
                'bin' => 'Pallet-S02',
                'lot_number' => 'LOT-PUM-2026',
                'batch_number' => 'BAT-3312',
                'initial_stock' => 2500,
            ],

            // FINISHED GOOD: CLASSIC SLIM FIT JEANS
            [
                'name' => 'EANS Vintage Slim Fit Indigo Denim Jeans (Style 501)',
                'sku' => 'FG-JNS-SLIM-V01',
                'barcode' => '890124099001',
                'category' => 'Denim & Fabric',
                'subcategory' => 'Finished Goods',
                'product_type' => 'finished_good',
                'color' => 'Medium Stone Enzyme Wash',
                'size' => '32 / 32',
                'material' => '98% Cotton 2% Elastane',
                'unit' => 'Pcs',
                'alternate_unit' => 'Carton',
                'conversion_rate' => 24, // 1 Carton = 24 Jeans
                'cost_price' => 12.80,
                'selling_price' => 28.50,
                'min_stock' => 100,
                'reorder_level' => 300,
                'rack' => 'FG-Warehouse',
                'shelf' => 'Bay-FG01',
                'bin' => 'Pallet-01',
                'lot_number' => 'LOT-FG-2026',
                'batch_number' => 'BAT-FG-001',
                'initial_stock' => 450,
            ],
        ];

        $createdProducts = [];

        foreach ($items as $data) {
            $cat = $categories[$data['category']] ?? null;
            $initialStock = $data['initial_stock'] ?? 0;
            unset($data['initial_stock'], $data['category']);

            $product = Product::updateOrCreate(
                ['sku' => $data['sku']],
                array_merge($data, [
                    'organization_id' => $org?->id,
                    'category_id' => $cat?->id,
                    'preferred_supplier_id' => $supplier?->id,
                    'slug' => Str::slug($data['name']),
                    'qr_code' => 'QR-' . $data['barcode'],
                    'is_active' => true,
                ])
            );

            $createdProducts[$product->sku] = $product;

            // Unit Conversions
            if (!empty($product->alternate_unit) && $product->conversion_rate > 1) {
                UnitConversion::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'from_unit' => strtoupper($product->alternate_unit),
                        'to_unit' => strtoupper($product->unit),
                    ],
                    [
                        'conversion_multiplier' => $product->conversion_rate,
                        'notes' => "1 {$product->alternate_unit} = {$product->conversion_rate} {$product->unit}",
                    ]
                );
            }

            // Assign Inventory Stock
            $targetWarehouse = ($product->product_type === 'packaging') ? $pkgWarehouse : $rmWarehouse;
            if ($targetWarehouse) {
                $inv = Inventory::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'warehouse_id' => $targetWarehouse->id,
                    ],
                    [
                        'quantity' => $initialStock,
                        'alert_quantity' => $product->reorder_level,
                    ]
                );

                // Initial ledger entry
                InventoryTransaction::firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'warehouse_id' => $targetWarehouse->id,
                        'transaction_type' => 'initial_balance',
                    ],
                    [
                        'quantity' => $initialStock,
                        'unit_cost' => $product->cost_price,
                        'reference_no' => 'INIT-JEANS-2026',
                        'notes' => 'Initial Jeans Manufacturing Item Master Stock Balance',
                    ]
                );
            }
        }

        // 3. Fabric Rolls with Unique Barcodes & Live Tracked Lengths
        $denimStretch = $createdProducts['FAB-DNM-STR-125'] ?? null;
        $denimRaw = $createdProducts['FAB-DNM-RAW-140'] ?? null;

        if ($denimStretch) {
            $rolls = [
                ['roll_no' => 'ROL-DNM-2026-0001', 'barcode' => 'ROL89012401', 'shade' => 'Deep Indigo (Shade A)', 'weight' => 42.5, 'length' => 105.0, 'rem' => 105.0],
                ['roll_no' => 'ROL-DNM-2026-0002', 'barcode' => 'ROL89012402', 'shade' => 'Deep Indigo (Shade A)', 'weight' => 41.8, 'length' => 102.5, 'rem' => 84.0], // partially used
                ['roll_no' => 'ROL-DNM-2026-0003', 'barcode' => 'ROL89012403', 'shade' => 'Medium Cast (Shade B)', 'weight' => 43.0, 'length' => 108.0, 'rem' => 108.0],
                ['roll_no' => 'ROL-DNM-2026-0004', 'barcode' => 'ROL89012404', 'shade' => 'Tint Cast (Shade C)', 'weight' => 40.5, 'length' => 98.0, 'rem' => 98.0],
            ];

            foreach ($rolls as $r) {
                FabricRoll::updateOrCreate(
                    ['roll_no' => $r['roll_no']],
                    [
                        'organization_id' => $org?->id,
                        'product_id' => $denimStretch->id,
                        'barcode' => $r['barcode'],
                        'fabric_code' => $denimStretch->sku,
                        'fabric_name' => $denimStretch->name,
                        'fabric_type' => 'Stretch Denim',
                        'color' => $denimStretch->color,
                        'shade' => $r['shade'],
                        'gsm' => $denimStretch->gsm,
                        'width' => $denimStretch->width,
                        'lot_number' => 'LOT-DNM-2026-A',
                        'batch_number' => 'BAT-9941',
                        'supplier_id' => $supplier?->id,
                        'warehouse_id' => $rmWarehouse->id,
                        'roll_weight' => $r['weight'],
                        'original_length' => $r['length'],
                        'remaining_length' => $r['rem'],
                        'received_date' => now()->subDays(5),
                        'status' => ($r['rem'] < $r['length']) ? 'partially_used' : 'available',
                        'notes' => 'Pre-shrunk Grade-A Denim Roll for Production',
                    ]
                );
            }
        }

        if ($denimRaw) {
            $rollsRaw = [
                ['roll_no' => 'ROL-DNM-2026-0005', 'barcode' => 'ROL89012405', 'shade' => 'Raw Rigid (Shade R1)', 'weight' => 46.0, 'length' => 92.0, 'rem' => 92.0],
                ['roll_no' => 'ROL-DNM-2026-0006', 'barcode' => 'ROL89012406', 'shade' => 'Raw Rigid (Shade R1)', 'weight' => 45.5, 'length' => 90.0, 'rem' => 90.0],
            ];

            foreach ($rollsRaw as $r) {
                FabricRoll::updateOrCreate(
                    ['roll_no' => $r['roll_no']],
                    [
                        'organization_id' => $org?->id,
                        'product_id' => $denimRaw->id,
                        'barcode' => $r['barcode'],
                        'fabric_code' => $denimRaw->sku,
                        'fabric_name' => $denimRaw->name,
                        'fabric_type' => 'Raw Rigid Denim',
                        'color' => $denimRaw->color,
                        'shade' => $r['shade'],
                        'gsm' => $denimRaw->gsm,
                        'width' => $denimRaw->width,
                        'lot_number' => 'LOT-DNM-2026-B',
                        'batch_number' => 'BAT-9942',
                        'supplier_id' => $supplier?->id,
                        'warehouse_id' => $rmWarehouse->id,
                        'roll_weight' => $r['weight'],
                        'original_length' => $r['length'],
                        'remaining_length' => $r['rem'],
                        'received_date' => now()->subDays(3),
                        'status' => 'available',
                    ]
                );
            }
        }

        // 4. Relational Boxes / Cartons with Contents
        $btn = $createdProducts['BTN-TCK-CU-17MM'] ?? null;
        $rvt = $createdProducts['RVT-AB-95MM'] ?? null;
        $zip = $createdProducts['ZIP-BRS-5-12CM'] ?? null;
        $lbl = $createdProducts['LBL-WVN-MAIN-01'] ?? null;

        $boxesData = [
            [
                'box_code' => 'BX-2026-00125',
                'barcode' => 'BOX89012401',
                'box_name' => 'Assorted Denim Metal Hardware Box #01',
                'box_type' => 'accessory_box',
                'items' => [
                    ['product' => $btn, 'qty' => 1000, 'unit' => 'Pcs', 'cost' => 0.08],
                    ['product' => $rvt, 'qty' => 2000, 'unit' => 'Pcs', 'cost' => 0.035],
                    ['product' => $zip, 'qty' => 250, 'unit' => 'Pcs', 'cost' => 0.28],
                ]
            ],
            [
                'box_code' => 'BX-2026-00126',
                'barcode' => 'BOX89012402',
                'box_name' => 'Jeans Labels & Trims Consolidated Box #02',
                'box_type' => 'trims_box',
                'items' => [
                    ['product' => $lbl, 'qty' => 3000, 'unit' => 'Pcs', 'cost' => 0.05],
                    ['product' => $createdProducts['LBL-LTH-PTCH-01'] ?? null, 'qty' => 500, 'unit' => 'Pcs', 'cost' => 0.45],
                    ['product' => $createdProducts['LBL-STN-CARE-01'] ?? null, 'qty' => 3000, 'unit' => 'Pcs', 'cost' => 0.03],
                ]
            ],
            [
                'box_code' => 'BX-2026-00127',
                'barcode' => 'BOX89012403',
                'box_name' => 'Bulk Brass Zippers Master Pack #03',
                'box_type' => 'carton',
                'items' => [
                    ['product' => $zip, 'qty' => 1500, 'unit' => 'Pcs', 'cost' => 0.28],
                ]
            ],
        ];

        foreach ($boxesData as $bd) {
            $box = Box::updateOrCreate(
                ['box_code' => $bd['box_code']],
                [
                    'organization_id' => $org?->id,
                    'barcode' => $bd['barcode'],
                    'box_name' => $bd['box_name'],
                    'box_type' => $bd['box_type'],
                    'supplier_id' => $supplier?->id,
                    'purchase_reference' => 'PO-JEANS-2026-01',
                    'warehouse_id' => $rmWarehouse->id,
                    'receiving_date' => now()->subDays(4),
                    'batch_number' => 'BAT-BX-2026',
                    'status' => 'stored',
                    'notes' => 'Sealed factory accessory box with itemized barcodes',
                ]
            );

            // Populate relational contents
            $box->items()->delete();
            $totQty = 0;
            foreach ($bd['items'] as $bi) {
                if ($bi['product']) {
                    BoxItem::create([
                        'box_id' => $box->id,
                        'product_id' => $bi['product']->id,
                        'quantity' => $bi['qty'],
                        'unit' => $bi['unit'],
                        'unit_cost' => $bi['cost'],
                    ]);
                    $totQty += $bi['qty'];
                }
            }
            $box->total_items = count($bd['items']);
            $box->total_quantity = $totQty;
            $box->save();
        }

        // 5. Authentic Jeans BOM Formulation for Production MRP
        $finishedGood = $createdProducts['FG-JNS-SLIM-V01'] ?? null;
        if ($finishedGood) {
            $bom = \App\Models\Bom::updateOrCreate(
                ['bom_no' => 'BOM-JEANS-SLIM-501'],
                [
                    'organization_id' => $org?->id,
                    'product_id' => $finishedGood->id,
                    'name' => 'Classic 5-Pocket Slim Fit Denim Jeans Formulation',
                    'version' => '2.0',
                    'batch_size' => 100, // Standard 100 Pcs Production Batch
                    'labor_cost' => 320.00, // Direct sewing & washing labor per 100 pcs
                    'overhead_cost' => 140.00, // Factory machine depreciation & steam
                    'notes' => 'Master BOM recipe including raw denim, trims, pocketing, enzymes & export packaging.',
                    'is_active' => true,
                ]
            );

            $bom->items()->delete();

            $bomMaterials = [
                ['sku' => 'FAB-DNM-STR-125', 'qty' => 145.0, 'unit' => 'Yard', 'waste' => 3.5], // 1.45 yds per jean
                ['sku' => 'FAB-TC-PCK-001', 'qty' => 30.0, 'unit' => 'Yard', 'waste' => 2.0],  // 0.3 yds pocketing
                ['sku' => 'ZIP-BRS-5-12CM', 'qty' => 100.0, 'unit' => 'Pcs', 'waste' => 1.0],  // 1 zipper per jean
                ['sku' => 'BTN-TCK-CU-17MM', 'qty' => 100.0, 'unit' => 'Pcs', 'waste' => 1.0], // 1 waist button
                ['sku' => 'RVT-AB-95MM', 'qty' => 600.0, 'unit' => 'Pcs', 'waste' => 2.0],     // 6 rivets per jean
                ['sku' => 'THD-TOP-GOLD-20', 'qty' => 4.5, 'unit' => 'Cone', 'waste' => 5.0],   // Topstitch thread
                ['sku' => 'THD-OVL-NAVY-40', 'qty' => 3.5, 'unit' => 'Cone', 'waste' => 4.0],   // Seaming thread
                ['sku' => 'LBL-LTH-PTCH-01', 'qty' => 100.0, 'unit' => 'Pcs', 'waste' => 0.5], // Leather patch
                ['sku' => 'LBL-WVN-MAIN-01', 'qty' => 100.0, 'unit' => 'Pcs', 'waste' => 1.0], // Main label
                ['sku' => 'LBL-STN-CARE-01', 'qty' => 100.0, 'unit' => 'Pcs', 'waste' => 1.0], // Care label
                ['sku' => 'CHM-ENZ-CEL-25K', 'qty' => 8.0, 'unit' => 'KG', 'waste' => 0.0],     // Enzyme wash
                ['sku' => 'CHM-PUM-STN-25K', 'qty' => 25.0, 'unit' => 'KG', 'waste' => 0.0],    // Stone wash
                ['sku' => 'PKG-PLY-RES-01', 'qty' => 100.0, 'unit' => 'Pcs', 'waste' => 1.0],  // Polybag
                ['sku' => 'PKG-CTN-7PLY-01', 'qty' => 5.0, 'unit' => 'Pcs', 'waste' => 0.0],    // Export cartons (1 per 20-24 pairs)
            ];

            foreach ($bomMaterials as $bm) {
                $matProd = $createdProducts[$bm['sku']] ?? null;
                if ($matProd) {
                    $unitCost = (float) $matProd->cost_price;
                    $totalCost = $bm['qty'] * $unitCost * (1 + ($bm['waste'] / 100));

                    \App\Models\BomItem::create([
                        'bom_id' => $bom->id,
                        'product_id' => $matProd->id,
                        'quantity' => $bm['qty'],
                        'unit' => $bm['unit'],
                        'wastage_percent' => $bm['waste'],
                        'unit_cost' => $unitCost,
                        'total_cost' => $totalCost,
                    ]);
                }
            }
        }
    }
}
