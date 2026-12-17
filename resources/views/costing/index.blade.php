<x-app-layout>
    <x-slot name="title">Garment Style Costing &amp; Margin</x-slot>
    <x-slot name="headerTitle">Jeans Style Costing &amp; Profit Margin Studio</x-slot>

    <div class="space-y-6" x-data="{
        styleName: 'Men Slim Tapered Stretch Denim',
        orderQty: 1000,
        fabricYardage: 1.45,
        fabricRate: 240,
        trimsCost: 65,
        washingCost: 85,
        dyeingCost: 25,
        cmCost: 110,
        overheadCost: 30,
        sellingPrice: 850,
        get fabricCost() { return this.fabricYardage * this.fabricRate; },
        get unitCost() { return this.fabricCost + this.trimsCost + this.washingCost + this.dyeingCost + this.cmCost + this.overheadCost; },
        get dozenCost() { return this.unitCost * 12; },
        get profitPerPc() { return this.sellingPrice - this.unitCost; },
        get marginPct() { return this.sellingPrice > 0 ? ((this.profitPerPc / this.sellingPrice) * 100) : 0; },
        get totalOrderCost() { return this.unitCost * this.orderQty; },
        get totalOrderRevenue() { return this.sellingPrice * this.orderQty; },
        get totalOrderProfit() { return this.profitPerPc * this.orderQty; }
    }">
        <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-[#DEE4EE] shadow-xs">
            <div>
                <h2 class="text-lg font-extrabold text-[#172A4A]">Garment Style Costing &amp; Margin Calculator</h2>
                <p class="text-xs text-[#5B6B85] mt-0.5">Calculate exact fabric, trims, washing, dyeing, CM &amp; overhead cost per piece and per dozen before buyer quotation.</p>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-[#254B85] text-white text-xs font-bold hover:bg-[#1B3A6B] transition flex items-center gap-1.5">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Print Costing Sheet</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Left 2 cols: Cost Inputs --}}
            <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-[#DEE4EE] shadow-xs space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-[#172A4A] mb-1">Style / Buyer Reference</label>
                        <input type="text" x-model="styleName" class="w-full px-3 py-2 text-xs font-semibold bg-[#F8FAFC]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#172A4A] mb-1">Order Quantity (Pcs)</label>
                        <input type="number" x-model.number="orderQty" min="1" class="w-full px-3 py-2 text-xs font-bold bg-[#F8FAFC]">
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-3 border-t border-slate-100">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Fabric Consumption (Yds/pc)</label>
                        <input type="number" step="0.01" x-model.number="fabricYardage" class="w-full px-3 py-2 text-xs font-mono bg-[#F8FAFC]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Fabric Rate ({{ $cur }}/Yd)</label>
                        <input type="number" step="0.01" x-model.number="fabricRate" class="w-full px-3 py-2 text-xs font-mono bg-[#F8FAFC]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Trims &amp; Accessories ({{ $cur }})</label>
                        <input type="number" step="0.01" x-model.number="trimsCost" class="w-full px-3 py-2 text-xs font-mono bg-[#F8FAFC]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Washing Cost ({{ $cur }}/pc)</label>
                        <input type="number" step="0.01" x-model.number="washingCost" class="w-full px-3 py-2 text-xs font-mono bg-[#F8FAFC]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Dyeing / Finish ({{ $cur }}/pc)</label>
                        <input type="number" step="0.01" x-model.number="dyeingCost" class="w-full px-3 py-2 text-xs font-mono bg-[#F8FAFC]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Cutting &amp; Sewing CM ({{ $cur }})</label>
                        <input type="number" step="0.01" x-model.number="cmCost" class="w-full px-3 py-2 text-xs font-mono bg-[#F8FAFC]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Packing &amp; Overhead ({{ $cur }})</label>
                        <input type="number" step="0.01" x-model.number="overheadCost" class="w-full px-3 py-2 text-xs font-mono bg-[#F8FAFC]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-[#254B85] mb-1">Buyer Selling / FOB ({{ $cur }})</label>
                        <input type="number" step="0.01" x-model.number="sellingPrice" class="w-full px-3 py-2 text-xs font-mono font-bold text-[#254B85] bg-[#EFF6FF]">
                    </div>
                </div>
            </div>

            {{-- Right Col: Live Margin Summary --}}
            <div class="bg-[#172A4A] text-white p-6 rounded-2xl shadow-sm flex flex-col justify-between space-y-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#D9902F]">Live Costing Summary</span>
                    <h3 class="text-base font-extrabold mt-0.5 truncate" x-text="styleName"></h3>
                </div>
                <div class="space-y-2.5 text-xs border-y border-white/15 py-4">
                    <div class="flex justify-between"><span class="text-slate-300">Fabric Cost / pc</span><span class="font-mono font-bold">{{ $cur }}<span x-text="fabricCost.toFixed(2)"></span></span></div>
                    <div class="flex justify-between"><span class="text-slate-300">Total Manufacturing Cost / pc</span><span class="font-mono font-bold">{{ $cur }}<span x-text="unitCost.toFixed(2)"></span></span></div>
                    <div class="flex justify-between"><span class="text-slate-300">Cost per Dozen (12 pcs)</span><span class="font-mono font-bold">{{ $cur }}<span x-text="dozenCost.toFixed(2)"></span></span></div>
                    <div class="flex justify-between pt-2 border-t border-white/10">
                        <span class="text-slate-200 font-bold">Net Profit / pc</span>
                        <span class="font-mono font-extrabold text-base" :class="profitPerPc >= 0 ? 'text-emerald-400' : 'text-rose-400'">{{ $cur }}<span x-text="profitPerPc.toFixed(2)"></span></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-200 font-bold">Gross Margin %</span>
                        <span class="px-2 py-0.5 rounded font-mono font-bold" :class="marginPct >= 15 ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300'"><span x-text="marginPct.toFixed(1)"></span>%</span>
                    </div>
                </div>
                <div class="text-xs space-y-1">
                    <div class="flex justify-between"><span class="text-slate-300">Order Revenue (<span x-text="orderQty"></span> pcs)</span><span class="font-mono font-bold">{{ $cur }}<span x-text="totalOrderRevenue.toLocaleString('en-US', {maximumFractionDigits:0})"></span></span></div>
                    <div class="flex justify-between"><span class="text-slate-300">Total Order Profit</span><span class="font-mono font-extrabold text-[#E9BD7C]">{{ $cur }}<span x-text="totalOrderProfit.toLocaleString('en-US', {maximumFractionDigits:0})"></span></span></div>
                </div>
            </div>
        </div>

        {{-- BOM Costing Reference Table (Exportable to Excel & PDF) --}}
        <div class="bg-white rounded-2xl border border-[#DEE4EE] shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="text-sm font-extrabold text-[#172A4A]">Bill of Materials (BOM) Costing Breakdown</h3>
                <p class="text-xs text-[#5B6B85]">Standard material cost vs selling price across configured denim recipes</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200">
                            <th class="px-4 py-3">BOM Code</th>
                            <th class="px-4 py-3">Finished Style / Product</th>
                            <th class="px-4 py-3 text-right">Material Cost</th>
                            <th class="px-4 py-3 text-right">Selling Price</th>
                            <th class="px-4 py-3 text-right">Est. Margin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($boms as $bom)
                            @php
                                $batchSize = max(1, (float)($bom->batch_size ?? 1));
                                $batchMatCost = $bom->items->sum(fn($i) => (float)($i->quantity ?? $i->quantity_per_unit ?? 0) * (float)($i->product?->cost_price ?? 0));
                                $matCost = $batchMatCost / $batchSize;
                                $sell = (float)($bom->product?->selling_price ?? 0);
                                $margin = $sell > 0 ? (($sell - $matCost) / $sell) * 100 : 0;
                            @endphp
                            <tr>
                                <td class="px-4 py-3 font-mono font-bold text-[#254B85]">{{ $bom->bom_code ?? $bom->code ?? 'BOM-'.$bom->id }}</td>
                                <td class="px-4 py-3 font-bold text-[#172A4A]">{{ $bom->product?->name ?? $bom->name }}</td>
                                <td class="px-4 py-3 text-right font-mono">{{ $cur }}{{ number_format($matCost, 2) }}</td>
                                <td class="px-4 py-3 text-right font-mono font-bold">{{ $cur }}{{ number_format($sell, 2) }}</td>
                                <td class="px-4 py-3 text-right font-mono font-bold {{ $margin >= 20 ? 'text-emerald-600' : 'text-amber-600' }}">{{ number_format($margin, 1) }}%</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">No BOM recipes configured yet. Create one in Bill of Materials to see automated costing.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
