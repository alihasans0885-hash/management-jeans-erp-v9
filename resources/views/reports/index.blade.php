<x-app-layout>
    <x-slot name="title">Analytics & Reports - Jeans ERP</x-slot>
    <x-slot name="headerTitle">Business Intelligence & Industrial Reports Hub</x-slot>

    <!-- Date Range Filter Bar -->
    <div class="bg-white rounded-xl p-4 shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] border border-[#E5EAF1] mb-6">
        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <span class="text-xs font-bold text-[#1B2B45]">Reporting Window:</span>
                <input type="date" name="start_date" value="{{ $startDate }}" class="py-1.5 px-3 rounded-lg border border-[#E5EAF1] text-xs bg-[#F4F7FB]/50 font-medium text-[#1B2B45]">
                <span class="text-xs text-[#738198]">to</span>
                <input type="date" name="end_date" value="{{ $endDate }}" class="py-1.5 px-3 rounded-lg border border-[#E5EAF1] text-xs bg-[#F4F7FB]/50 font-medium text-[#1B2B45]">
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#3478F6] text-white text-xs font-bold hover:bg-blue-600 transition shadow-xs">Filter</button>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('reports.financial') }}" class="px-3.5 py-1.5 rounded-lg bg-blue-50 text-[#3478F6] text-xs font-bold hover:bg-blue-100 transition flex items-center gap-1.5 border border-blue-200">
                    <i data-lucide="scale" class="w-4 h-4"></i>
                    <span>Financial Statements (P&L, Balance Sheet)</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Quick Stats in Selected Period -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Sales In Period</span>
                <h3 class="text-2xl font-black text-[#1B2B45] mt-1"><span x-text="currencySymbol">$</span>{{ number_format($totalSales, 2) }}</h3>
                <span class="text-[11px] text-[#16A36A] font-semibold mt-0.5 inline-block">Net Commercial Revenue</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[#3478F6]">
                <i data-lucide="trending-up" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Procurement In Period</span>
                <h3 class="text-2xl font-black text-[#E7A33E] mt-1"><span x-text="currencySymbol">$</span>{{ number_format($totalPurchases, 2) }}</h3>
                <span class="text-[11px] text-[#738198] font-medium mt-0.5 inline-block">Inbound Purchase Orders</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-[#E7A33E]">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Expenses In Period</span>
                <h3 class="text-2xl font-black text-[#E5484D] mt-1"><span x-text="currencySymbol">$</span>{{ number_format($totalExpenses, 2) }}</h3>
                <span class="text-[11px] text-[#738198] font-medium mt-0.5 inline-block">Disbursed Factory Costs</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center text-[#E5484D]">
                <i data-lucide="credit-card" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl p-4.5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#738198]">Current Inventory Value</span>
                <h3 class="text-2xl font-black text-[#3478F6] mt-1"><span x-text="currencySymbol">$</span>{{ number_format($stockValuation, 2) }}</h3>
                <span class="text-[11px] text-[#738198] font-medium mt-0.5 inline-block">Multi-Store Raw & FG Value</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[#3478F6]">
                <i data-lucide="boxes" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Exportable Enterprise Reports Grid -->
    <h3 class="text-xs font-bold uppercase tracking-wider text-[#738198] mb-4">Enterprise Analytical Reports Catalog</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- Sales Reports Group -->
        <div class="bg-white rounded-xl p-5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#3478F6] flex items-center justify-center mb-3">
                    <i data-lucide="trending-up" class="w-5 h-5"></i>
                </div>
                <h4 class="text-sm font-bold text-[#1B2B45]">Sales & Customer Invoices</h4>
                <p class="text-xs text-[#738198] mt-1">Breakdown of customer orders, tax collected, and dispatch fulfillment status.</p>
            </div>
            <div class="pt-4 border-t border-[#E5EAF1] flex items-center justify-between mt-4">
                <a href="{{ route('reports.export', ['type' => 'sales']) }}" class="text-xs font-bold text-[#3478F6] hover:underline flex items-center gap-1">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>Export CSV</span>
                </a>
                <a href="{{ route('sales.index') }}" class="text-xs text-[#738198] hover:text-[#1B2B45]">Browse Live →</a>
            </div>
        </div>

        <!-- Procurement Reports Group -->
        <div class="bg-white rounded-xl p-5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-[#E7A33E] flex items-center justify-center mb-3">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                </div>
                <h4 class="text-sm font-bold text-[#1B2B45]">Procurement & Supplier Reports</h4>
                <p class="text-xs text-[#738198] mt-1">Supplier purchase orders, accounts payable due aging, and freight arrival verification logs.</p>
            </div>
            <div class="pt-4 border-t border-[#E5EAF1] flex items-center justify-between mt-4">
                <a href="{{ route('reports.export', ['type' => 'purchases']) }}" class="text-xs font-bold text-[#E7A33E] hover:underline flex items-center gap-1">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>Export CSV</span>
                </a>
                <a href="{{ route('purchases.index') }}" class="text-xs text-[#738198] hover:text-[#1B2B45]">Browse Live →</a>
            </div>
        </div>

        <!-- Inventory Valuation Reports Group -->
        <div class="bg-white rounded-xl p-5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#16A36A] flex items-center justify-center mb-3">
                    <i data-lucide="boxes" class="w-5 h-5"></i>
                </div>
                <h4 class="text-sm font-bold text-[#1B2B45]">Inventory & Stock Valuation</h4>
                <p class="text-xs text-[#738198] mt-1">Warehouse balance valuation, critical reorder warnings, and cross-depot stock allocations.</p>
            </div>
            <div class="pt-4 border-t border-[#E5EAF1] flex items-center justify-between mt-4">
                <div class="flex items-center gap-2">
                    <a href="{{ route('reports.export', ['type' => 'inventory']) }}" class="text-xs font-bold text-[#16A36A] hover:underline flex items-center gap-1">
                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                        <span>CSV</span>
                    </a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('reports.printable', ['type' => 'stock_valuation', 'orientation' => 'portrait']) }}" target="_blank" class="text-xs font-bold text-[#3478F6] hover:underline flex items-center gap-1">
                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                        <span>Print A4</span>
                    </a>
                </div>
                <a href="{{ route('inventory.index') }}" class="text-xs text-[#738198] hover:text-[#1B2B45]">Browse Live →</a>
            </div>
        </div>

        <!-- Fabric Rolls & Shade Tracking Report Group -->
        <div class="bg-white rounded-xl p-5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#3478F6] flex items-center justify-center mb-3">
                    <i data-lucide="scroll" class="w-5 h-5"></i>
                </div>
                <h4 class="text-sm font-bold text-[#1B2B45]">Denim Fabric Rolls & Shade Audit</h4>
                <p class="text-xs text-[#738198] mt-1">Serialized roll barcodes, lot numbers, denim shade variations, and unconsumed cutting lengths.</p>
            </div>
            <div class="pt-4 border-t border-[#E5EAF1] flex items-center justify-between mt-4">
                <div class="flex items-center gap-2">
                    <a href="{{ route('reports.export', ['type' => 'rolls']) }}" class="text-xs font-bold text-[#3478F6] hover:underline flex items-center gap-1">
                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                        <span>CSV</span>
                    </a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('reports.printable', ['type' => 'fabric_rolls', 'orientation' => 'landscape']) }}" target="_blank" class="text-xs font-bold text-[#3478F6] hover:underline flex items-center gap-1">
                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                        <span>Print A4</span>
                    </a>
                </div>
                <a href="{{ route('fabric-rolls.index') }}" class="text-xs text-[#738198] hover:text-[#1B2B45]">Browse Live →</a>
            </div>
        </div>

        <!-- Box & Carton Accessories Manifest Report Group -->
        <div class="bg-white rounded-xl p-5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-[#D97706] flex items-center justify-center mb-3">
                    <i data-lucide="box" class="w-5 h-5"></i>
                </div>
                <h4 class="text-sm font-bold text-[#1B2B45]">Box & Carton Accessories Tracking</h4>
                <p class="text-xs text-[#738198] mt-1">Relational container tracking, itemized buttons, rivets, zippers, and packaged trims.</p>
            </div>
            <div class="pt-4 border-t border-[#E5EAF1] flex items-center justify-between mt-4">
                <div class="flex items-center gap-2">
                    <a href="{{ route('reports.export', ['type' => 'boxes']) }}" class="text-xs font-bold text-[#D97706] hover:underline flex items-center gap-1">
                        <i data-lucide="download" class="w-3.5 h-3.5"></i>
                        <span>CSV</span>
                    </a>
                    <span class="text-slate-300">|</span>
                    <a href="{{ route('reports.printable', ['type' => 'boxes', 'orientation' => 'portrait']) }}" target="_blank" class="text-xs font-bold text-[#3478F6] hover:underline flex items-center gap-1">
                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                        <span>Print A4</span>
                    </a>
                </div>
                <a href="{{ route('boxes.index') }}" class="text-xs text-[#738198] hover:text-[#1B2B45]">Browse Live →</a>
            </div>
        </div>

        <!-- Production Orders & MRP Group -->
        <div class="bg-white rounded-xl p-5 border border-[#E5EAF1] shadow-[0_1px_3px_0_rgba(17,29,50,0.03)] flex flex-col justify-between">
            <div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#16A36A] flex items-center justify-center mb-3">
                    <i data-lucide="factory" class="w-5 h-5"></i>
                </div>
                <h4 class="text-sm font-bold text-[#1B2B45]">Jeans Production & MRP Wastage</h4>
                <p class="text-xs text-[#738198] mt-1">Cutting floor batches, sewing work orders, quality control pass rates, and scrap analytics.</p>
            </div>
            <div class="pt-4 border-t border-[#E5EAF1] flex items-center justify-between mt-4">
                <a href="{{ route('reports.export', ['type' => 'production']) }}" class="text-xs font-bold text-[#16A36A] hover:underline flex items-center gap-1">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>Export CSV</span>
                </a>
                <a href="{{ route('production.index') }}" class="text-xs text-[#738198] hover:text-[#1B2B45]">Browse Live →</a>
            </div>
        </div>
    </div>
</x-app-layout>
