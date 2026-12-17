<x-app-layout>
    <x-slot name="title">Executive Analytics Dashboard - JMCL - Jeans Manufacturing Company Ltd.</x-slot>
    <x-slot name="headerTitle">Executive Analytics & Industrial Business Intelligence</x-slot>

    <div x-data="{
        chartPeriod: '12M',
        currencySymbol: '{{ $org['currency_symbol'] ?? '৳' }}',
        selectedWarehouseFilter: '',
        allMonths: {{ json_encode($chartMonths) }},
        allSales: {{ json_encode($salesChartData) }},
        allPurchases: {{ json_encode($purchasesChartData) }},
        allInventoryTrend: {{ json_encode($inventoryTrendData) }},
        categoryLabels: {{ json_encode($categoriesStock->pluck('name')) }},
        categoryValues: {{ json_encode($categoriesStock->pluck('stock_valuation')) }},
        warehouseNames: {{ json_encode($warehouses->pluck('name')->toArray()) }},
        warehouseValues: {{ json_encode($warehouses->pluck('valuation')->toArray()) }},
        warehouseUnits: {{ json_encode($warehouses->pluck('total_quantity')->toArray()) }},

        init() {
            this.renderInventoryTrendChart();
            this.renderCategoryChart();
            this.renderPurchaseBarChart();
            this.renderWarehouseBarChart();
        },

        renderInventoryTrendChart() {
            const ctx = document.getElementById('inventoryTrendChart');
            if (!ctx) return;
            if (window.invTrendChartInstance) window.invTrendChartInstance.destroy();

            window.invTrendChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: this.allMonths,
                    datasets: [
                        {
                            label: 'Inventory Valuation (' + this.currencySymbol + ')',
                            data: this.allInventoryTrend,
                            borderColor: '#3478F6',
                            backgroundColor: 'rgba(52, 120, 246, 0.08)',
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.35,
                            pointRadius: 4,
                            pointBackgroundColor: '#3478F6',
                        },
                        {
                            label: 'Sales Revenue (' + this.currencySymbol + ')',
                            data: this.allSales,
                            borderColor: '#16A36A',
                            backgroundColor: 'transparent',
                            borderWidth: 2,
                            borderDash: [4, 4],
                            tension: 0.35,
                            pointRadius: 3,
                            pointBackgroundColor: '#16A36A',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', align: 'end', labels: { boxWidth: 10, font: { size: 11, family: 'Inter', weight: '500' } } },
                        tooltip: { backgroundColor: '#111D32', titleFont: { size: 12 }, bodyFont: { size: 11 }, padding: 10, cornerRadius: 8 }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { font: { size: 10, family: 'Inter' } } },
                        y: { grid: { color: '#E5EAF1' }, ticks: { font: { size: 10, family: 'Inter' }, callback: v => this.currencySymbol + v.toLocaleString() } }
                    }
                }
            });
        },

        renderCategoryChart() {
            const ctx = document.getElementById('categoryDonutChart');
            if (!ctx) return;
            if (window.catDonutChartInstance) window.catDonutChartInstance.destroy();

            const colors = ['#3478F6', '#16A36A', '#E7A33E', '#8B5CF6', '#EC4899', '#06B6D4', '#E5484D'];

            window.catDonutChartInstance = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: this.categoryLabels,
                    datasets: [{
                        data: this.categoryValues,
                        backgroundColor: colors,
                        borderWidth: 2,
                        borderColor: '#FFFFFF',
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10, family: 'Inter' } } }
                    }
                }
            });
        },

        renderPurchaseBarChart() {
            const ctx = document.getElementById('purchaseBarChart');
            if (!ctx) return;
            if (window.purchBarChartInstance) window.purchBarChartInstance.destroy();

            window.purchBarChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: this.allMonths.slice(-6),
                    datasets: [{
                        label: 'Purchase Volume (' + this.currencySymbol + ')',
                        data: this.allPurchases.slice(-6),
                        backgroundColor: '#E7A33E',
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { font: { size: 10, family: 'Inter' } } },
                        y: { grid: { color: '#E5EAF1' }, ticks: { font: { size: 10, family: 'Inter' }, callback: v => this.currencySymbol + v.toLocaleString() } }
                    }
                }
            });
        },

        renderWarehouseBarChart() {
            const ctx = document.getElementById('warehouseBarChart');
            if (!ctx) return;
            if (window.whBarChartInstance) window.whBarChartInstance.destroy();

            window.whBarChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: this.warehouseNames.map(n => n.length > 15 ? n.substring(0, 15) + '...' : n),
                    datasets: [{
                        label: 'Total Units',
                        data: this.warehouseUnits,
                        backgroundColor: '#3478F6',
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { font: { size: 10, family: 'Inter' } } },
                        y: { grid: { color: '#E5EAF1' }, ticks: { font: { size: 10, family: 'Inter' } } }
                    }
                }
            });
        }
    }">

        <!-- Quick actions -->
        <nav class="erp-quick" aria-label="Quick actions">
            @foreach ([['pos.index','shopping-cart','New sale (POS)'],['purchases.create','truck','New purchase'],['requisitions.create','clipboard-list','New requisition'],['production.create','factory','New production order'],['scanner.index','scan-line','Scan barcode'],['reports.index','bar-chart-3','Reports']] as [$r,$icon,$label])
                @if (Route::has($r))
                    <a href="{{ route($r) }}"><i data-lucide="{{ $icon }}"></i>{{ $label }}</a>
                @endif
            @endforeach
        </nav>

        <!-- Denim production flow -->
        <section class="erp-flow" aria-labelledby="flow-title">
            <header>
                <h2 id="flow-title">Denim production flow</h2>
                <p>Target achieved: <b>{{ $efficiency === null ? 'No data' : $efficiency.'%' }}</b></p>
                <p>QC rejection: <b>{{ $rejectRate === null ? 'No data' : $rejectRate.'%' }}</b></p>
            </header>
            <ol>
                @foreach ($pipeline as [$label, $count, $note, $route])
                    <li>
                        <a @if (Route::has($route)) href="{{ route($route) }}" @endif>
                            <span>{{ $label }}</span>
                            <strong>{{ number_format($count) }}</strong>
                            <small>{{ $note }}</small>
                        </a>
                    </li>
                @endforeach
            </ol>
        </section>

        <!-- Department summaries -->
        <section class="erp-dept" aria-label="Department summaries">
            @foreach ($departments as $name => $rows)
                <article>
                    <h3>{{ $name }}</h3>
                    <dl>
                        @forelse ($rows as $label => $value)
                            <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                        @empty
                            <div><dt>No records yet</dt></div>
                        @endforelse
                    </dl>
                </article>
            @endforeach
        </section>

        <!-- Dashboard Header Bar -->
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-lg font-black text-[#1B2B45] tracking-tight">Plant Performance & Inventory Analytics</h2>
                <p class="text-xs text-[#738198]">Real-time operational metrics across JMCL Manufacturing Plants &bull; Updated {{ now()->format('M d, Y H:i') }}</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <div class="flex items-center bg-white border border-[#E5EAF1] rounded-xl p-1 text-xs font-semibold text-slate-700 shadow-sm">
                    <span class="px-2.5 py-1 text-slate-400">Range:</span>
                    <button @click="chartPeriod = '6M'" :class="chartPeriod === '6M' ? 'bg-[#3478F6] text-white' : 'text-slate-600 hover:text-slate-900'" class="px-2 py-0.5 rounded-lg transition">6M</button>
                    <button @click="chartPeriod = '12M'" :class="chartPeriod === '12M' ? 'bg-[#3478F6] text-white' : 'text-slate-600 hover:text-slate-900'" class="px-2 py-0.5 rounded-lg transition">12M</button>
                    <button @click="chartPeriod = 'YTD'" :class="chartPeriod === 'YTD' ? 'bg-[#3478F6] text-white' : 'text-slate-600 hover:text-slate-900'" class="px-2 py-0.5 rounded-lg transition">YTD</button>
                </div>
                <a href="{{ route('reports.index') }}" class="px-3 py-1.5 rounded-xl border border-[#E5EAF1] bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-sm">
                    <i data-lucide="download" class="w-3.5 h-3.5 text-slate-400"></i>
                    <span>Export BI Report</span>
                </a>
                <button onclick="window.location.reload()" class="p-2 rounded-xl border border-[#E5EAF1] bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition shadow-sm" title="Refresh Live Data">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- ROW 1: 8 EXECUTIVE KPI CARDS (REAL DATABASE DRIVEN)            -->
        <!-- ============================================================== -->
        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 mb-6">
            <!-- 1. Total Inventory Value -->
            <a href="{{ route('inventory.index') }}" class="card-enterprise p-4 hover:border-[#3478F6]/40 transition group">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#738198]">Total Stock Valuation</span>
                    <div class="w-7 h-7 rounded-lg bg-blue-50 text-[#3478F6] flex items-center justify-center font-bold">
                        <i data-lucide="banknote" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-[#1B2B45] mt-1.5 tracking-tight">
                    <span x-text="currencySymbol">$</span>{{ number_format($totalStockValue, 2) }}
                </div>
                <div class="flex items-center justify-between mt-1 text-[10px]">
                    <span class="text-[#738198] font-medium">{{ number_format($totalInventoryUnits) }} Physical units</span>
                    <span class="text-[#16A36A] font-bold inline-flex items-center gap-0.5"><i data-lucide="trending-up" class="w-3 h-3"></i> Active</span>
                </div>
            </a>

            <!-- 2. Total Items / SKUs -->
            <a href="{{ route('products.index') }}" class="card-enterprise p-4 hover:border-[#3478F6]/40 transition group">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#738198]">Total Items / SKUs</span>
                    <div class="w-7 h-7 rounded-lg bg-indigo-50 text-[#635BFF] flex items-center justify-center font-bold">
                        <i data-lucide="package" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-[#1B2B45] mt-1.5 tracking-tight">
                    {{ number_format($totalProductsCount) }} <span class="text-xs font-bold text-slate-400">SKUs</span>
                </div>
                <div class="flex items-center justify-between mt-1 text-[10px]">
                    <span class="text-[#738198] font-medium">Catalog items & parts</span>
                    <span class="text-[#3478F6] font-bold">Verified</span>
                </div>
            </a>

            <!-- 3. Total Warehouse Stock -->
            <a href="{{ route('warehouses.index') }}" class="card-enterprise p-4 hover:border-[#3478F6]/40 transition group">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#738198]">Warehouses Stock</span>
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-[#16A36A] flex items-center justify-center font-bold">
                        <i data-lucide="warehouse" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-[#1B2B45] mt-1.5 tracking-tight">
                    {{ count($warehouses) }} <span class="text-xs font-bold text-slate-400">Stores</span>
                </div>
                <div class="flex items-center justify-between mt-1 text-[10px]">
                    <span class="text-[#738198] font-medium">{{ number_format($totalInventoryUnits) }} units on hand</span>
                    <span class="text-[#16A36A] font-bold">Balanced</span>
                </div>
            </a>

            <!-- 4. Low Stock Items -->
            <a href="{{ route('inventory.index') }}?filter=low_stock" class="card-enterprise p-4 hover:border-[#E5484D]/40 transition group">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#738198]">Low Stock Alerts</span>
                    <div class="w-7 h-7 rounded-lg bg-rose-50 text-[#E5484D] flex items-center justify-center font-bold">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-[#E5484D] mt-1.5 tracking-tight">
                    {{ $lowStockCount }} <span class="text-xs font-bold text-slate-400">Items</span>
                </div>
                <div class="flex items-center justify-between mt-1 text-[10px]">
                    <span class="text-[#738198] font-medium">{{ $criticalStockCount }} Critical reorder level</span>
                    <span class="text-[#E5484D] font-bold">Action req.</span>
                </div>
            </a>

            <!-- 5. Pending Requisitions -->
            <a href="{{ route('requisitions.index') }}?status=pending_approval" class="card-enterprise p-4 hover:border-[#3478F6]/40 transition group">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#738198]">Pending Requisitions</span>
                    <div class="w-7 h-7 rounded-lg bg-amber-50 text-[#E7A33E] flex items-center justify-center font-bold">
                        <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-[#E7A33E] mt-1.5 tracking-tight">
                    {{ $pendingRequisitionsCount }} <span class="text-xs font-bold text-slate-400">Reqs</span>
                </div>
                <div class="flex items-center justify-between mt-1 text-[10px]">
                    <span class="text-[#738198] font-medium">Store material requests</span>
                    <span class="text-[#E7A33E] font-bold">Awaiting auth</span>
                </div>
            </a>

            <!-- 6. Pending Purchase Orders -->
            <a href="{{ route('purchases.index') }}?status=pending" class="card-enterprise p-4 hover:border-[#3478F6]/40 transition group">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#738198]">Pending Purchase Orders</span>
                    <div class="w-7 h-7 rounded-lg bg-purple-50 text-[#8B5CF6] flex items-center justify-center font-bold">
                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-[#1B2B45] mt-1.5 tracking-tight">
                    {{ $pendingPurchasesCount }} <span class="text-xs font-bold text-slate-400">POs</span>
                </div>
                <div class="flex items-center justify-between mt-1 text-[10px]">
                    <span class="text-[#738198] font-medium"><span x-text="currencySymbol">$</span>{{ number_format($pendingPurchasesAmount, 2) }}</span>
                    <span class="text-[#8B5CF6] font-bold">Inbound</span>
                </div>
            </a>

            <!-- 7. Today's Purchase -->
            <a href="{{ route('purchases.index') }}" class="card-enterprise p-4 hover:border-[#3478F6]/40 transition group">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#738198]">Today's Procurement</span>
                    <div class="w-7 h-7 rounded-lg bg-blue-50 text-[#3478F6] flex items-center justify-center font-bold">
                        <i data-lucide="truck" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-[#1B2B45] mt-1.5 tracking-tight">
                    <span x-text="currencySymbol">$</span>{{ number_format($todayPurchasesAmount, 2) }}
                </div>
                <div class="flex items-center justify-between mt-1 text-[10px]">
                    <span class="text-[#738198] font-medium">Daily supplier orders</span>
                    <span class="text-[#3478F6] font-bold">Verified</span>
                </div>
            </a>

            <!-- 8. Today's Production -->
            <a href="{{ route('production.index') }}" class="card-enterprise p-4 hover:border-[#3478F6]/40 transition group">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#738198]">Today's Production</span>
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-[#16A36A] flex items-center justify-center font-bold">
                        <i data-lucide="cpu" class="w-4 h-4"></i>
                    </div>
                </div>
                <div class="text-xl font-black text-[#16A36A] mt-1.5 tracking-tight">
                    {{ number_format($todayProductionUnits) }} <span class="text-xs font-bold text-slate-400">Units</span>
                </div>
                <div class="flex items-center justify-between mt-1 text-[10px]">
                    <span class="text-[#738198] font-medium">{{ $activeProductionOrdersCount }} active floor orders</span>
                    <span class="text-[#16A36A] font-bold">On track</span>
                </div>
            </a>
        </div>

        <!-- ============================================================== -->
        <!-- ROW 2: BI CHARTS (INVENTORY VALUATION TREND & CATEGORY DONUT)  -->
        <!-- ============================================================== -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
            <div class="lg:col-span-2 card-enterprise p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#738198]">Inventory Valuation & Revenue Trend</h3>
                        <p class="text-sm font-black text-[#1B2B45] mt-0.5">Moving Asset Baseline vs Commercial Deliveries</p>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-[#3478F6]">12 Months Trend</span>
                </div>
                <div class="h-64">
                    <canvas id="inventoryTrendChart"></canvas>
                </div>
            </div>

            <div class="card-enterprise p-5">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#738198]">Stock Category Distribution</h3>
                        <p class="text-sm font-black text-[#1B2B45] mt-0.5">Capital Share by Category</p>
                    </div>
                </div>
                <div class="h-52 relative">
                    <canvas id="categoryDonutChart"></canvas>
                </div>
                <div class="mt-3 pt-2 border-t border-[#E5EAF1] flex justify-between text-xs font-bold">
                    <span class="text-[#738198]">Total Category Asset:</span>
                    <span class="text-[#1B2B45] font-black"><span x-text="currencySymbol">$</span>{{ number_format($categoryTotalVal, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- ROW 3: PURCHASE ANALYSIS & WAREHOUSE COMPARISON                -->
        <!-- ============================================================== -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
            <!-- Monthly Purchase Bar Chart -->
            <div class="card-enterprise p-5">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#738198]">Monthly Procurement Expenditure</h3>
                        <p class="text-sm font-black text-[#1B2B45] mt-0.5">Direct Raw Materials & Inbound Purchasing</p>
                    </div>
                    <span class="text-[10px] font-bold text-[#E7A33E] bg-amber-50 px-2 py-0.5 rounded">6-Month Inbound</span>
                </div>
                <div class="h-56">
                    <canvas id="purchaseBarChart"></canvas>
                </div>
            </div>

            <!-- Warehouse Stock Distribution -->
            <div class="card-enterprise p-5">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#738198]">Warehouse Stock Distribution</h3>
                        <p class="text-sm font-black text-[#1B2B45] mt-0.5">Physical Units per Central Store & Depots</p>
                    </div>
                    <span class="text-[10px] font-bold text-[#3478F6] bg-blue-50 px-2 py-0.5 rounded">{{ count($warehouses) }} Active Locations</span>
                </div>
                <div class="h-56">
                    <canvas id="warehouseBarChart"></canvas>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- ROW 4 & 5: OPERATIONAL TABLES (CRITICAL ALERTS & PENDING APPROVALS) -->
        <!-- ============================================================== -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
            <!-- Critical Stock Alerts Table -->
            <div class="card-enterprise overflow-hidden">
                <div class="p-4 border-b border-[#E5EAF1] flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-md bg-rose-50 text-[#E5484D] flex items-center justify-center font-bold">
                            <i data-lucide="alert-octagon" class="w-3.5 h-3.5"></i>
                        </div>
                        <h4 class="text-xs font-bold text-[#1B2B45] uppercase tracking-wide">Critical Stock Reorder Alerts</h4>
                    </div>
                    <a href="{{ route('inventory.index') }}?filter=low_stock" class="text-xs font-bold text-[#3478F6] hover:underline">View All Low Stock</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-[#E5EAF1] text-[10px] uppercase font-bold text-[#738198]">
                                <th class="py-2.5 px-3">Item & SKU</th>
                                <th class="py-2.5 px-3 text-center">Available</th>
                                <th class="py-2.5 px-3 text-center">Reorder Lvl</th>
                                <th class="py-2.5 px-3 text-right">Unit Cost</th>
                                <th class="py-2.5 px-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5EAF1]">
                            @forelse($lowStockItems->take(5) as $item)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="py-2.5 px-3">
                                        <div class="font-bold text-[#1B2B45]">{{ $item->name }}</div>
                                        <div class="text-[10px] text-[#738198] font-mono">{{ $item->sku }}</div>
                                    </td>
                                    <td class="py-2.5 px-3 text-center font-bold text-[#E5484D]">
                                        {{ number_format($item->total_stock) }} {{ $item->unit }}
                                    </td>
                                    <td class="py-2.5 px-3 text-center font-medium text-[#738198]">
                                        {{ number_format($item->reorder_level) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-mono font-medium">
                                        <span x-text="currencySymbol">$</span>{{ number_format($item->cost_price, 2) }}
                                    </td>
                                    <td class="py-2.5 px-3 text-right">
                                        <a href="{{ route('purchases.create') }}" class="px-2 py-0.5 rounded bg-amber-50 text-[#E7A33E] hover:bg-amber-100 font-bold text-[10px] transition">
                                            Reorder
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-slate-400">All inventory items are currently above safety threshold.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pending Approvals Queue -->
            <div class="card-enterprise overflow-hidden">
                <div class="p-4 border-b border-[#E5EAF1] flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-md bg-amber-50 text-[#E7A33E] flex items-center justify-center font-bold">
                            <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i>
                        </div>
                        <h4 class="text-xs font-bold text-[#1B2B45] uppercase tracking-wide">Pending Authorization Queue</h4>
                    </div>
                    <a href="{{ route('approvals.index') }}" class="text-xs font-bold text-[#3478F6] hover:underline">Approval Center</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-[#E5EAF1] text-[10px] uppercase font-bold text-[#738198]">
                                <th class="py-2.5 px-3">Ref #</th>
                                <th class="py-2.5 px-3">Subject</th>
                                <th class="py-2.5 px-3">Requester</th>
                                <th class="py-2.5 px-3 text-center">Status</th>
                                <th class="py-2.5 px-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5EAF1]">
                            @forelse($pendingApprovals as $app)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="py-2.5 px-3 font-mono font-bold text-[#3478F6]">{{ $app->reference_no }}</td>
                                    <td class="py-2.5 px-3 font-semibold text-[#1B2B45] max-w-[150px] truncate">{{ $app->title }}</td>
                                    <td class="py-2.5 px-3 text-[#738198]">{{ $app->requester?->name ?? 'Staff' }}</td>
                                    <td class="py-2.5 px-3 text-center">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-[#E7A33E]">Pending</span>
                                    </td>
                                    <td class="py-2.5 px-3 text-right">
                                        <a href="{{ route('approvals.index') }}" class="px-2 py-0.5 rounded bg-blue-50 text-[#3478F6] hover:bg-blue-100 font-bold text-[10px] transition">
                                            Review
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-slate-400">No authorization requests pending approval.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- ROW 6: RECENT PHYSICAL STOCK MOVEMENTS LEDGER                  -->
        <!-- ============================================================== -->
        <div class="card-enterprise overflow-hidden mb-6">
            <div class="p-4 border-b border-[#E5EAF1] flex items-center justify-between">
                <div>
                    <h4 class="text-xs font-bold text-[#1B2B45] uppercase tracking-wide">Live Stock Movement Ledger</h4>
                    <p class="text-xs text-[#738198]">Verified physical inventory deductions, receipts, and floor issues</p>
                </div>
                <a href="{{ route('inventory.index') }}" class="text-xs font-bold text-[#3478F6] hover:underline">Full Stock Ledger</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-[#E5EAF1] text-[10px] uppercase font-bold text-[#738198]">
                            <th class="py-2.5 px-4">Item & Code</th>
                            <th class="py-2.5 px-4">Warehouse</th>
                            <th class="py-2.5 px-4 text-center">Movement Type</th>
                            <th class="py-2.5 px-4 text-center">Quantity Delta</th>
                            <th class="py-2.5 px-4 text-right">Unit Valuation</th>
                            <th class="py-2.5 px-4">Date & Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5EAF1]">
                        @forelse($stockHistory as $txn)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-2.5 px-4">
                                    <div class="font-bold text-[#1B2B45]">{{ $txn->product?->name ?? 'Inventory SKU' }}</div>
                                    <div class="text-[10px] font-mono text-[#738198]">{{ $txn->product?->sku }}</div>
                                </td>
                                <td class="py-2.5 px-4 text-slate-700 font-medium">{{ $txn->warehouse?->name ?? 'Store' }}</td>
                                <td class="py-2.5 px-4 text-center">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                                        {{ str_replace('_', ' ', $txn->transaction_type) }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-4 text-center font-bold font-mono {{ $txn->quantity >= 0 ? 'text-[#16A36A]' : 'text-[#E5484D]' }}">
                                    {{ $txn->quantity > 0 ? '+' : '' }}{{ number_format($txn->quantity, 2) }}
                                </td>
                                <td class="py-2.5 px-4 text-right font-mono font-medium">
                                    <span x-text="currencySymbol">$</span>{{ number_format($txn->cost_price, 2) }}
                                </td>
                                <td class="py-2.5 px-4 text-[#738198] font-mono">
                                    {{ $txn->created_at->format('M d, H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-400">No recent inventory movements recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>