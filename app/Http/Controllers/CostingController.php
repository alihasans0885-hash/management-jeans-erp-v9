<?php

namespace App\Http\Controllers;

use App\Models\Bom;
use App\Models\Organization;
use App\Models\Product;
use Illuminate\Http\Request;

class CostingController extends Controller
{
    public function __invoke(Request $request)
    {
        $org = Organization::first();
        $cur = $org?->currency_symbol ?? '৳';

        $boms = Bom::with(['product', 'items.product'])->latest()->get();
        $finishedProducts = Product::where('is_active', true)->orderBy('name')->get();

        return view('costing.index', compact('org', 'cur', 'boms', 'finishedProducts'));
    }
}
