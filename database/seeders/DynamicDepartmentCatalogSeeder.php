<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MeasurementUnit;
use App\Models\Department;
use App\Models\Category;
use App\Models\ItemCollection;
use App\Models\CustomFieldDefinition;

class DynamicDepartmentCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Measurement Units
        $units = [
            ['name' => 'Pieces', 'code' => 'PCS', 'type' => 'count'],
            ['name' => 'Yards', 'code' => 'YDS', 'type' => 'length'],
            ['name' => 'Meters', 'code' => 'MTR', 'type' => 'length'],
            ['name' => 'Kilograms', 'code' => 'KG', 'type' => 'weight'],
            ['name' => 'Grams', 'code' => 'GM', 'type' => 'weight'],
            ['name' => 'Gross (144 pcs)', 'code' => 'GRS', 'type' => 'count'],
            ['name' => 'Cones', 'code' => 'CONE', 'type' => 'count'],
            ['name' => 'Box', 'code' => 'BOX', 'type' => 'count'],
            ['name' => 'Carton', 'code' => 'CTN', 'type' => 'count'],
            ['name' => 'Rolls', 'code' => 'ROLL', 'type' => 'count'],
            ['name' => 'Sets', 'code' => 'SET', 'type' => 'count'],
            ['name' => 'Liters', 'code' => 'LTR', 'type' => 'volume'],
        ];

        foreach ($units as $u) {
            MeasurementUnit::updateOrCreate(['code' => $u['code']], $u);
        }

        // 2. Map Existing & New Categories to Departments
        $deptStore = Department::where('code', 'STORE')->first();
        $deptCutting = Department::where('code', 'CUTTING')->first();
        $deptSewing = Department::where('code', 'SEWING')->first();
        $deptWashing = Department::where('code', 'WASHING')->first();
        $deptFinishing = Department::where('code', 'FINISHING')->first();
        $deptMnt = Department::where('code', 'MAINTENANCE')->first();
        $deptIt = Department::where('code', 'IT')->first();

        // Map existing categories to departments if not yet assigned
        Category::whereNull('department_id')->each(function ($cat) use ($deptStore, $deptCutting, $deptSewing, $deptWashing, $deptFinishing) {
            $slug = strtolower($cat->slug ?? $cat->name);
            if (str_contains($slug, 'denim') || str_contains($slug, 'fabric') || str_contains($slug, 'cotton') || str_contains($slug, 'twill') || str_contains($slug, 'lining')) {
                $cat->update(['department_id' => $deptStore?->id, 'item_type' => 'raw_material', 'default_unit' => 'YDS', 'track_roll' => true]);
            } elseif (str_contains($slug, 'zipper') || str_contains($slug, 'button') || str_contains($slug, 'rivet') || str_contains($slug, 'label') || str_contains($slug, 'thread')) {
                $cat->update(['department_id' => $deptStore?->id, 'item_type' => 'accessory', 'default_unit' => 'PCS']);
            } elseif (str_contains($slug, 'wash') || str_contains($slug, 'enzyme') || str_contains($slug, 'chemical')) {
                $cat->update(['department_id' => $deptWashing?->id, 'item_type' => 'chemical', 'default_unit' => 'KG']);
            } elseif (str_contains($slug, 'cut') || str_contains($slug, 'blade') || str_contains($slug, 'knife')) {
                $cat->update(['department_id' => $deptCutting?->id, 'item_type' => 'consumable', 'default_unit' => 'PCS']);
            } elseif (str_contains($slug, 'sew') || str_contains($slug, 'needle') || str_contains($slug, 'bobbin')) {
                $cat->update(['department_id' => $deptSewing?->id, 'item_type' => 'consumable', 'default_unit' => 'PCS']);
            } elseif (str_contains($slug, 'finish') || str_contains($slug, 'carton') || str_contains($slug, 'poly')) {
                $cat->update(['department_id' => $deptFinishing?->id, 'item_type' => 'packaging', 'default_unit' => 'PCS']);
            } else {
                $cat->update(['department_id' => $deptStore?->id, 'item_type' => 'raw_material', 'default_unit' => 'PCS']);
            }
        });

        // 3. Seed Department-Specific Categories & Subcategories
        $newCategories = [
            // Cutting Department
            [
                'name' => 'Cutting Tools & Blades',
                'slug' => 'cutting-tools-blades',
                'code' => 'CUT-BLD',
                'department_id' => $deptCutting?->id,
                'item_type' => 'tools',
                'default_unit' => 'PCS',
                'children' => [
                    ['name' => 'Straight Knife Blade 8 inch', 'slug' => 'straight-knife-blade-8-inch', 'code' => 'CUT-BLD-8IN', 'item_type' => 'tools', 'default_unit' => 'PCS'],
                    ['name' => 'Band Knife Continuous Blade', 'slug' => 'band-knife-blade', 'code' => 'CUT-BLD-BAND', 'item_type' => 'tools', 'default_unit' => 'PCS'],
                    ['name' => 'Perforated Marker Paper', 'slug' => 'perforated-marker-paper', 'code' => 'CUT-PPR-MARK', 'item_type' => 'consumable', 'default_unit' => 'ROLL'],
                    ['name' => 'Tailor Chalk & Marking Pencil', 'slug' => 'tailor-chalk-pencil', 'code' => 'CUT-CHALK', 'item_type' => 'consumable', 'default_unit' => 'BOX'],
                ]
            ],
            // Sewing Department
            [
                'name' => 'Sewing Machine Needles & Parts',
                'slug' => 'sewing-needles-parts',
                'code' => 'SEW-NDL',
                'department_id' => $deptSewing?->id,
                'item_type' => 'spare_part',
                'default_unit' => 'PCS',
                'children' => [
                    ['name' => 'Groz-Beckert Needle 140/22 Jeans', 'slug' => 'groz-beckert-needle-140-22', 'code' => 'SEW-NDL-140', 'item_type' => 'spare_part', 'default_unit' => 'BOX'],
                    ['name' => 'Rotary Hook Assembly', 'slug' => 'rotary-hook-assembly', 'code' => 'SEW-HOOK-ROT', 'item_type' => 'spare_part', 'default_unit' => 'PCS'],
                    ['name' => 'Heavy Duty Feed Dog', 'slug' => 'heavy-duty-feed-dog', 'code' => 'SEW-FEED-DOG', 'item_type' => 'spare_part', 'default_unit' => 'PCS'],
                    ['name' => 'Jeans Waistband Presser Foot', 'slug' => 'jeans-waistband-presser-foot', 'code' => 'SEW-PRESS-FOOT', 'item_type' => 'spare_part', 'default_unit' => 'PCS'],
                ]
            ],
            // Washing Department Chemicals
            [
                'name' => 'Denim Washing Chemicals',
                'slug' => 'denim-washing-chemicals',
                'code' => 'WASH-CHM',
                'department_id' => $deptWashing?->id,
                'item_type' => 'chemical',
                'default_unit' => 'KG',
                'children' => [
                    ['name' => 'Cellulase Bio-Polish Enzyme', 'slug' => 'cellulase-bio-polish-enzyme', 'code' => 'WASH-ENZ-BIO', 'item_type' => 'chemical', 'default_unit' => 'KG'],
                    ['name' => 'Silicon Micro-Emulsion Softener', 'slug' => 'silicon-softener', 'code' => 'WASH-SFT-SIL', 'item_type' => 'chemical', 'default_unit' => 'KG'],
                    ['name' => 'Potassium Permanganate Spray Grade', 'slug' => 'potassium-permanganate', 'code' => 'WASH-KMN-O4', 'item_type' => 'chemical', 'default_unit' => 'KG'],
                    ['name' => 'Sodium Hypochlorite Bleach 12%', 'slug' => 'sodium-hypochlorite-bleach', 'code' => 'WASH-BLC-HYP', 'item_type' => 'chemical', 'default_unit' => 'LTR'],
                    ['name' => 'Turkish Volcanic Pumice Stone 3-5cm', 'slug' => 'volcanic-pumice-stone', 'code' => 'WASH-STN-PUM', 'item_type' => 'consumable', 'default_unit' => 'KG'],
                ]
            ],
            // Maintenance & Plant Engineering
            [
                'name' => 'Plant Machinery Spares & Bearings',
                'slug' => 'machinery-spares-bearings',
                'code' => 'MNT-SPR',
                'department_id' => $deptMnt?->id,
                'item_type' => 'spare_part',
                'default_unit' => 'PCS',
                'children' => [
                    ['name' => 'SKF Deep Groove Ball Bearing 6204', 'slug' => 'skf-ball-bearing-6204', 'code' => 'MNT-BRG-6204', 'item_type' => 'spare_part', 'default_unit' => 'PCS'],
                    ['name' => 'Industrial V-Belt B-52 Heavy Duty', 'slug' => 'industrial-vbelt-b52', 'code' => 'MNT-BLT-B52', 'item_type' => 'spare_part', 'default_unit' => 'PCS'],
                    ['name' => 'Air Compressor Filter Cartridge', 'slug' => 'compressor-filter-cartridge', 'code' => 'MNT-FLT-COMP', 'item_type' => 'spare_part', 'default_unit' => 'PCS'],
                ]
            ],
            // IT & Systems Infrastructure
            [
                'name' => 'IT Hardware & Barcode Peripherals',
                'slug' => 'it-hardware-barcode',
                'code' => 'IT-HRD',
                'department_id' => $deptIt?->id,
                'item_type' => 'it_equipment',
                'default_unit' => 'PCS',
                'children' => [
                    ['name' => 'Zebra Industrial 4-inch Barcode Printer', 'slug' => 'zebra-industrial-barcode-printer', 'code' => 'IT-PRN-ZEBRA', 'item_type' => 'it_equipment', 'default_unit' => 'PCS'],
                    ['name' => 'Honeywell 2D Wireless Barcode Scanner', 'slug' => 'honeywell-2d-wireless-scanner', 'code' => 'IT-SCN-HONEY', 'item_type' => 'it_equipment', 'default_unit' => 'PCS'],
                    ['name' => 'Cat6 Shielded Industrial Network Cable', 'slug' => 'cat6-shielded-cable', 'code' => 'IT-CBL-CAT6', 'item_type' => 'consumable', 'default_unit' => 'BOX'],
                ]
            ],
        ];

        foreach ($newCategories as $parentData) {
            $children = $parentData['children'] ?? [];
            unset($parentData['children']);

            $parent = Category::updateOrCreate(['slug' => $parentData['slug']], $parentData);

            foreach ($children as $childData) {
                $childData['parent_id'] = $parent->id;
                $childData['department_id'] = $parent->department_id;
                Category::updateOrCreate(['slug' => $childData['slug']], $childData);
            }
        }

        // 4. Seed Dynamic Collections with Automated Rules
        $collections = [
            [
                'name' => 'Denim Fabric & Raw Materials',
                'slug' => 'denim-fabric-raw-materials',
                'department_id' => $deptStore?->id,
                'color' => '#1E3A8A',
                'icon' => 'layers',
                'description' => 'Denim rolls, twill, pocketing fabrics, and fusible interlinings',
                'rule_criteria' => ['item_type' => 'raw_material'],
            ],
            [
                'name' => 'Jeans Metal Trims & Zippers',
                'slug' => 'jeans-metal-trims-zippers',
                'department_id' => $deptStore?->id,
                'color' => '#B45309',
                'icon' => 'tag',
                'description' => 'Brass zippers, tack buttons, rivets, sliders, and metal hardware',
                'rule_criteria' => ['item_type' => 'accessory'],
            ],
            [
                'name' => 'Sewing Floor Essentials',
                'slug' => 'sewing-floor-essentials',
                'department_id' => $deptSewing?->id,
                'color' => '#047857',
                'icon' => 'scissors',
                'description' => 'Sewing threads, needles, bobbins, loopers, and presser feet',
                'rule_criteria' => ['department_code' => 'SEWING'],
            ],
            [
                'name' => 'Washing Plant Recipes & Chemicals',
                'slug' => 'washing-plant-chemicals',
                'department_id' => $deptWashing?->id,
                'color' => '#0284C7',
                'icon' => 'droplet',
                'description' => 'Bio-enzymes, softeners, pumice stones, and bleaching agents',
                'rule_criteria' => ['item_type' => 'chemical'],
            ],
            [
                'name' => 'Carton Packaging & Poly Bags',
                'slug' => 'carton-packaging-poly-bags',
                'department_id' => $deptFinishing?->id,
                'color' => '#6D28D9',
                'icon' => 'package',
                'description' => 'Master cartons, poly bags, hang tags, barcode stickers, and tape',
                'rule_criteria' => ['item_type' => 'packaging'],
            ],
        ];

        foreach ($collections as $col) {
            ItemCollection::updateOrCreate(['slug' => $col['slug']], $col);
        }

        // Auto-assign products to matching collections based on rule criteria
        $allProducts = \App\Models\Product::with('category')->get();
        foreach (ItemCollection::all() as $col) {
            $rule = $col->rule_criteria;
            if (!$rule) continue;

            $matchingProductIds = $allProducts->filter(function ($p) use ($rule, $col) {
                if (isset($rule['item_type']) && $p->item_type !== $rule['item_type']) {
                    return false;
                }
                if (isset($rule['department_code']) && $col->department_id && $p->department_id !== $col->department_id) {
                    return false;
                }
                return true;
            })->pluck('id')->toArray();

            $col->products()->syncWithoutDetaching($matchingProductIds);
        }

        // 5. Seed Dynamic Custom Field Definitions
        $fabricCat = Category::where('slug', 'denim-fabric')->first();
        if ($fabricCat) {
            CustomFieldDefinition::updateOrCreate(
                ['field_key' => 'fabric_gsm'],
                [
                    'category_id' => $fabricCat->id,
                    'department_id' => $deptStore?->id,
                    'field_name' => 'Fabric Weight (GSM)',
                    'field_type' => 'number',
                    'is_required' => true,
                    'placeholder' => 'e.g. 420',
                    'sort_order' => 1,
                ]
            );
            CustomFieldDefinition::updateOrCreate(
                ['field_key' => 'cuttable_width_inch'],
                [
                    'category_id' => $fabricCat->id,
                    'department_id' => $deptStore?->id,
                    'field_name' => 'Cuttable Width (Inches)',
                    'field_type' => 'decimal',
                    'is_required' => true,
                    'placeholder' => 'e.g. 58.5',
                    'sort_order' => 2,
                ]
            );
            CustomFieldDefinition::updateOrCreate(
                ['field_key' => 'fabric_weave'],
                [
                    'category_id' => $fabricCat->id,
                    'department_id' => $deptStore?->id,
                    'field_name' => 'Weave Structure',
                    'field_type' => 'select',
                    'options' => ['3/1 Right Hand Twill', '3/1 Left Hand Twill', 'Broken Twill', 'Cross Hatch', 'Plain Weave'],
                    'sort_order' => 3,
                ]
            );
        }

        $zipperCat = Category::where('slug', 'like', '%zipper%')->first();
        if ($zipperCat) {
            CustomFieldDefinition::updateOrCreate(
                ['field_key' => 'zipper_teeth_size'],
                [
                    'category_id' => $zipperCat->id,
                    'department_id' => $deptStore?->id,
                    'field_name' => 'Teeth Gauge Size',
                    'field_type' => 'select',
                    'options' => ['#3 Metal', '#4.5 Jeans', '#5 Metal', '#5 Brass', '#8 Chunky'],
                    'sort_order' => 1,
                ]
            );
        }

        $chemCat = Category::where('slug', 'denim-washing-chemicals')->first();
        if ($chemCat) {
            CustomFieldDefinition::updateOrCreate(
                ['field_key' => 'chemical_ph_value'],
                [
                    'category_id' => $chemCat->id,
                    'department_id' => $deptWashing?->id,
                    'field_name' => 'Target pH Range',
                    'field_type' => 'text',
                    'placeholder' => 'e.g. 5.5 - 6.5',
                    'sort_order' => 1,
                ]
            );
            CustomFieldDefinition::updateOrCreate(
                ['field_key' => 'hazard_safety_class'],
                [
                    'category_id' => $chemCat->id,
                    'department_id' => $deptWashing?->id,
                    'field_name' => 'GHS Hazard Classification',
                    'field_type' => 'select',
                    'options' => ['Non-Hazardous', 'Corrosive (Class 8)', 'Oxidizing Agent (Class 5.1)', 'Skin Irritant'],
                    'sort_order' => 2,
                ]
            );
        }
    }
}
