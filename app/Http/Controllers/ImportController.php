<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ImportController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService
    ) {}

    public function index()
    {
        $warehouses = Warehouse::where('is_active', true)->orderBy('name')->get();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('products.import', compact('warehouses', 'categories'));
    }

    public function template()
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="jmcl_products_import_template.csv"',
        ];

        $callback = function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['name', 'sku', 'barcode', 'category', 'product_type', 'color', 'size', 'gsm', 'unit', 'cost_price', 'selling_price', 'reorder_level', 'opening_stock']);
            fputcsv($out, ['12.5 oz Stretch Denim Indigo', 'FAB-DNM-125', '890124001125', 'Denim Fabrics', 'raw_material', 'Deep Indigo', '58 in', '380 GSM', 'Yds', '240', '310', '100', '500']);
            fputcsv($out, ['Brass Rivets 9mm Antique', 'TRM-RVT-009', '890124002009', 'Trims & Accessories', 'accessory', 'Antique Brass', '9mm', '', 'Pcs', '2.50', '4.00', '500', '2000']);
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
            'warehouse_id' => 'nullable|exists:warehouses,id',
            'default_category_id' => 'required|exists:categories,id',
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $handle = fopen($path, 'r');
        if (! $handle) {
            return back()->with('error', 'Unable to read uploaded CSV file.');
        }

        $rawHeader = fgetcsv($handle);
        if (! $rawHeader) {
            fclose($handle);
            return back()->with('error', 'CSV file is empty.');
        }

        // Strip UTF-8 BOM from first header cell if present
        $rawHeader[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $rawHeader[0]);
        $headers = array_map(fn ($h) => strtolower(trim((string) $h)), $rawHeader);

        $created = 0;
        $updated = 0;
        $defaultCatId = (int) $validated['default_category_id'];
        $warehouseId = $validated['warehouse_id'] ?? null;

        DB::transaction(function () use ($handle, $headers, $defaultCatId, $warehouseId, &$created, &$updated) {
            while (($row = fgetcsv($handle)) !== false) {
                if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                    continue;
                }
                $data = [];
                foreach ($headers as $idx => $key) {
                    $data[$key] = isset($row[$idx]) ? trim((string) $row[$idx]) : '';
                }

                $name = $data['name'] ?? '';
                $sku = strtoupper($data['sku'] ?? '');
                if ($name === '' || $sku === '') {
                    continue;
                }

                $catId = $defaultCatId;
                if (! empty($data['category'])) {
                    $cat = Category::firstOrCreate(
                        ['name' => $data['category']],
                        ['slug' => Str::slug($data['category']), 'is_active' => true]
                    );
                    $catId = $cat->id;
                }

                $existing = Product::where('sku', $sku)->first();
                $barcode = ! empty($data['barcode']) ? $data['barcode'] : ($existing?->barcode ?: '890' . rand(100000000, 999999999));

                $attrs = [
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'barcode' => $barcode,
                    'qr_code' => 'QR-' . $barcode,
                    'category_id' => $catId,
                    'product_type' => $data['product_type'] ?: 'raw_material',
                    'color' => $data['color'] ?: null,
                    'size' => $data['size'] ?: null,
                    'gsm' => $data['gsm'] ?: null,
                    'unit' => $data['unit'] ?: 'Pcs',
                    'cost_price' => is_numeric($data['cost_price'] ?? null) ? (float) $data['cost_price'] : 0,
                    'selling_price' => is_numeric($data['selling_price'] ?? null) ? (float) $data['selling_price'] : 0,
                    'wholesale_price' => is_numeric($data['selling_price'] ?? null) ? (float) $data['selling_price'] : 0,
                    'reorder_level' => is_numeric($data['reorder_level'] ?? null) ? (int) $data['reorder_level'] : 10,
                    'is_active' => true,
                ];

                if ($existing) {
                    $existing->update($attrs);
                    $product = $existing;
                    $updated++;
                } else {
                    $product = Product::create(array_merge(['sku' => $sku], $attrs));
                    $created++;
                }

                $opening = is_numeric($data['opening_stock'] ?? null) ? (float) $data['opening_stock'] : 0;
                if ($warehouseId && $opening > 0) {
                    $this->inventoryService->adjustStock(
                        $product->id,
                        $warehouseId,
                        $opening,
                        'purchase',
                        'CSV-' . $sku,
                        'Bulk CSV Opening Stock Import',
                        (float) $product->cost_price
                    );
                }
            }
        });

        fclose($handle);

        return redirect()->route('products.index')
            ->with('success', "Bulk import completed: {$created} new product(s) created, {$updated} updated.");
    }
}
