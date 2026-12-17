<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
    @php
        $cur = $org['currency_symbol'] ?? '৳';
        $kpis = [
            ['Total Sales', $cur.number_format($totalSales), $cur.number_format($currentMonthSales).' this month', 'sales.index', 'receipt'],
            ['Stock Valuation', $cur.number_format($totalStockValue), number_format($totalInventoryUnits).' units in store', 'inventory.index', 'package'],
            ['Pending Purchases', number_format($pendingPurchasesCount), $cur.number_format($pendingPurchasesAmount).' awaiting receipt', 'purchases.index', 'shopping-bag'],
            ['Supplier Payables', $cur.number_format($pendingSupplierPayments), 'Accounts payable', 'suppliers.index', 'wallet'],
        ];
    @endphp
    <div class="erp-dash space-y-6">
        {{-- Page Header --}}
        <div class="erp-title">
            <div>
                <h2>{{ __('Factory Executive Dashboard') }}</h2>
                <p class="text-xs text-[#64748B] mt-0.5">{{ now()->format('l, d F Y') }}</p>
            </div>
            <nav>
                @if (Route::has('production.create'))
                    <a class="main inline-flex items-center gap-1.5" href="{{ route('production.create') }}">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> {{ __('New Production Order') }}
                    </a>
                @endif
                @if (Route::has('purchases.create'))
                    <a class="inline-flex items-center gap-1.5" href="{{ route('purchases.create') }}">
                        <i data-lucide="shopping-bag" class="w-3.5 h-3.5 text-[#D97706]"></i> {{ __('New Purchase') }}
                    </a>
                @endif
                @if (Route::has('sales.create'))
                    <a class="inline-flex items-center gap-1.5" href="{{ route('sales.create') }}">
                        <i data-lucide="receipt" class="w-3.5 h-3.5 text-[#1E40AF]"></i> {{ __('New Sale') }}
                    </a>
                @endif
                @if (Route::has('barcodes.labels'))
                    <a class="inline-flex items-center gap-1.5" href="{{ route('barcodes.labels') }}">
                        <i data-lucide="qr-code" class="w-3.5 h-3.5 text-[#1E40AF]"></i> {{ __('QR & Labels') }}
                    </a>
                @endif
            </nav>
        </div>

        {{-- KPI Cards --}}
        <div class="erp-kpi">
            @foreach ($kpis as $idx => [$label, $value, $note, $route, $icon])
                <a href="{{ route($route) }}" class="group">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-semibold text-[#64748B]">{{ __($label) }}</span>
                        <i data-lucide="{{ $icon }}"></i>
                    </div>
                    <strong data-kpi-idx="{{ $idx }}">{{ $value }}</strong>
                    <small class="flex items-center justify-between mt-1">
                        <span>{{ $note }}</span>
                        <span class="text-[#1E40AF] font-semibold opacity-0 group-hover:opacity-100 transition">&rarr;</span>
                    </small>
                </a>
            @endforeach
        </div>

        {{-- Quick Entry & Operations Brief --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <section class="lg:col-span-2 bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs"
                     x-data="{
                         mode: 'production',
                         entryText: '',
                         selectedProductId: null,
                         department: 'Cutting',
                         suggestions: [],
                         submitting: false,
                         statusMsg: '',
                         statusOk: true,
                         timer: null,
                         fetchSuggestions() {
                             clearTimeout(this.timer);
                             this.selectedProductId = null;
                             const q = this.entryText.split(/\s*(?:x|\*|:|\+|->|\d+)\s*/i)[0].trim();
                             if (q.length < 2) { this.suggestions = []; return; }
                             this.timer = setTimeout(async () => {
                                 try {
                                     const res = await fetch('{{ route('global-search') }}?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } });
                                     const data = await res.json();
                                     this.suggestions = (data.results || []).filter(r => r.type === 'Product');
                                 } catch { this.suggestions = []; }
                             }, 200);
                         },
                         pickSuggestion(item) {
                             const skuMatch = item.meta.match(/SKU:\s*([^\s•]+)/);
                             const code = skuMatch ? skuMatch[1] : item.title;
                             this.entryText = code + ' x ';
                             this.suggestions = [];
                             this.$nextTick(() => this.$refs.quickInput.focus());
                         },
                         async submitQuick() {
                             if (!this.entryText.trim() || this.submitting) return;
                             this.submitting = true;
                             this.statusMsg = '';
                             try {
                                 const res = await fetch('{{ route('quick-entry') }}', {
                                     method: 'POST',
                                     headers: {
                                         'Content-Type': 'application/json',
                                         'Accept': 'application/json',
                                         'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                                     },
                                     body: JSON.stringify({
                                         mode: this.mode,
                                         entry_text: this.entryText,
                                         product_id: this.selectedProductId,
                                         department: this.department
                                     })
                                 });
                                 const data = await res.json();
                                 this.statusOk = !!data.ok;
                                 this.statusMsg = data.message || 'Entry processed.';
                                 if (data.ok && data.entry) {
                                     this.entryText = '';
                                     window.dispatchEvent(new CustomEvent('notify', { detail: { id: Date.now(), type: 'success', message: data.message } }));
                                     setTimeout(() => window.location.reload(), 1200);
                                 }
                             } catch {
                                 this.statusOk = false;
                                 this.statusMsg = 'Could not submit entry. Please try again.';
                             }
                             this.submitting = false;
                         }
                     }">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                    <div>
                        <h3 class="text-sm font-bold text-[#0F172A]">{{ __('Quick Entry') }}</h3>
                        <p class="text-xs text-[#64748B]">Type item &amp; qty, e.g. <code class="px-1.5 py-0.5 rounded bg-slate-100 text-[#0F172A]">SKU-001 x 250</code> or <code class="px-1.5 py-0.5 rounded bg-slate-100 text-[#0F172A]">Denim x 100 -&gt; Sewing</code></p>
                    </div>
                    <div class="flex items-center gap-1 bg-[#F8FAFC] p-1 rounded-lg border border-[#E2E8F0] text-xs font-semibold">
                        <button type="button" @click="mode = 'production'" :class="mode === 'production' ? 'erp-btn-indigo shadow-2xs' : 'text-[#64748B] hover:text-[#0F172A]'" class="px-2.5 py-1 rounded-md transition">{{ __('Production') }}</button>
                        <button type="button" @click="mode = 'store'" :class="mode === 'store' ? 'erp-btn-indigo shadow-2xs' : 'text-[#64748B] hover:text-[#0F172A]'" class="px-2.5 py-1 rounded-md transition">{{ __('Store Issue') }}</button>
                        <button type="button" @click="mode = 'stock'" :class="mode === 'stock' ? 'erp-btn-gold shadow-2xs' : 'text-[#64748B] hover:text-[#0F172A]'" class="px-2.5 py-1 rounded-md transition">{{ __('Stock Add') }}</button>
                    </div>
                </div>

                <form @submit.prevent="submitQuick()" class="relative flex flex-col sm:flex-row gap-2">
                    <div class="relative flex-1">
                        <input x-ref="quickInput" type="text" x-model="entryText" @input="fetchSuggestions()"
                               :placeholder="mode === 'production' ? 'Product / SKU x Qty...' : (mode === 'store' ? 'Item x Qty -> Department...' : 'Product / SKU x Qty...')"
                               class="w-full py-2 px-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] text-xs font-medium text-[#0F172A] focus:bg-white">
                        <div x-show="suggestions.length > 0" x-cloak @click.away="suggestions = []"
                             class="absolute left-0 right-0 mt-1 bg-white rounded-lg shadow-lg border border-[#E2E8F0] z-30 overflow-hidden">
                            <template x-for="(s, i) in suggestions" :key="i">
                                <button type="button" @click="pickSuggestion(s)" class="w-full text-left px-3 py-2 hover:bg-[#F8FAFC] flex items-center justify-between text-xs border-b border-slate-100 last:border-0">
                                    <span class="font-semibold text-[#0F172A]" x-text="s.title"></span>
                                    <span class="text-[11px] text-[#64748B] font-mono" x-text="s.meta"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                    <select x-show="mode === 'store'" x-model="department" x-cloak class="sm:w-32 py-2 px-2.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] text-xs font-semibold text-[#0F172A]">
                        <option value="Cutting">Cutting</option>
                        <option value="Sewing">Sewing</option>
                        <option value="Washing">Washing</option>
                        <option value="Dyeing">Dyeing</option>
                        <option value="Finishing">Finishing</option>
                        <option value="Packing">Packing</option>
                    </select>
                    <button type="submit" :disabled="submitting" class="erp-btn-indigo px-4 py-2 rounded-lg text-xs font-semibold transition flex items-center justify-center gap-1.5 disabled:opacity-60">
                        <i data-lucide="send" class="w-3.5 h-3.5"></i>
                        <span x-text="submitting ? 'Saving...' : 'Submit'"></span>
                    </button>
                </form>

                <div x-show="statusMsg" x-cloak class="mt-2.5 text-xs font-medium px-3 py-2 rounded-lg" :class="statusOk ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'" x-text="statusMsg"></div>
            </section>

            {{-- Operations Brief --}}
            <section class="erp-ai flex flex-col justify-between">
                <header>
                    <h3 class="text-sm font-bold text-[#0F172A]">{{ __('Operations Brief') }}</h3>
                    <button type="button" id="ai-run">{{ __('Generate Summary') }}</button>
                </header>
                <p id="ai-out" aria-live="polite" class="text-xs text-[#475569] bg-[#F8FAFC] p-3 rounded-lg border border-[#E2E8F0]">On-demand summary of sales, purchases, stock and quality.</p>
            </section>
        </div>

        {{-- Production Pipeline --}}
        <section class="erp-flow">
            <header>
                <h3 class="text-sm font-bold text-[#0F172A] mr-auto">{{ __('Production Pipeline') }}</h3>
                <p class="text-[#64748B]">Target Achieved <b class="text-[#0F172A]">{{ $efficiency === null ? 'No data' : $efficiency.'%' }}</b></p>
                <p class="text-[#64748B]">QC Rejection <b class="text-[#0F172A]">{{ $rejectRate === null ? 'No data' : $rejectRate.'%' }}</b></p>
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

        {{-- Financial & Stock Charts --}}
        @php
            $sortedCats = collect($categoriesStock)->sortByDesc('stock_valuation')->values();
            $topCats = $sortedCats->take(5);
            $otherVal = (float) $sortedCats->slice(5)->sum('stock_valuation');
            $chartCats = $topCats->map(fn($c) => ['name' => $c->name, 'val' => (float) $c->stock_valuation])->values();
            if ($otherVal > 0) {
                $chartCats->push(['name' => 'Other Categories', 'val' => $otherVal]);
            }
            $catColors = ['#0F172A', '#1E40AF', '#3B82F6', '#D97706', '#10B981', '#94A3B8'];
            $catGrandTotal = max(1, (float) $chartCats->sum('val'));
        @endphp
        <div class="erp-charts">
            <article class="wide">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div>
                        <h3 class="text-sm font-bold text-[#0F172A]">Sales vs Purchases</h3>
                        <p class="text-xs text-[#64748B]">Monthly revenue against procurement</p>
                    </div>
                    <div class="erp-range">
                        <button type="button" data-n="6">6M</button>
                        <button type="button" data-n="12" class="on">12M</button>
                    </div>
                </div>
                <div><canvas id="trade"></canvas></div>
            </article>
            <article class="flex flex-col justify-between">
                <div class="mb-2">
                    <h3 class="text-sm font-bold text-[#0F172A]">Stock by Category</h3>
                    <p class="text-xs text-[#64748B]">Top inventory valuation breakdown</p>
                </div>
                <div class="relative h-40 my-1">
                    <canvas id="cats"></canvas>
                </div>
                <ul class="mt-2 space-y-1.5 text-xs border-t border-[#E2E8F0] pt-2.5">
                    @foreach($chartCats as $ci => $cc)
                        @php $pct = round(($cc['val'] / $catGrandTotal) * 100, 1); @endphp
                        <li class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 min-w-0">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background: {{ $catColors[$ci % count($catColors)] }}"></span>
                                <span class="truncate text-[#475569] font-medium">{{ $cc['name'] }}</span>
                            </span>
                            <span class="shrink-0 font-mono font-semibold text-[#0F172A]">
                                {{ $cur }}{{ number_format($cc['val']) }}
                                <span class="text-[10px] text-[#64748B]">({{ $pct }}%)</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </article>
        </div>

        {{-- Live Cross-Department Activity Feed --}}
        <section class="bg-white rounded-xl border border-[#E2E8F0] p-5 shadow-xs"
                 x-data="jmclLiveActivity()"
                 x-init="init()">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-[#0F172A]">{{ __('Live Department Activity') }}</h3>
                        <p class="text-[11px] text-[#64748B]">Real-time stream across Store, Production, Purchase, Sales, Accounts &amp; Admin &bull; Synced <span class="font-mono" x-text="updatedAt"></span></p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-1 text-[11px] font-semibold">
                    <template x-for="tab in ['All', 'Store', 'Warehouse', 'Production', 'Purchase', 'Sales', 'Accounts', 'IT', 'HR', 'Admin']" :key="tab">
                        <button type="button" @click="deptFilter = tab"
                                :class="deptFilter === tab ? 'erp-btn-indigo' : 'bg-[#F8FAFC] text-[#64748B] border border-[#E2E8F0] hover:text-[#0F172A]'"
                                class="px-2.5 py-1 rounded-md transition" x-text="tab"></button>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2.5">
                <template x-if="loading && feed.length === 0">
                    <div class="col-span-full py-6 text-center text-xs text-[#64748B]">Loading live department activity...</div>
                </template>
                <template x-for="(item, idx) in filteredFeed" :key="item.title + '_' + item.ts + '_' + idx">
                    <a :href="item.url" class="flex items-start justify-between gap-3 p-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-white hover:border-[#93C5FD] transition">
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5 mb-1">
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-[#EFF6FF] text-[#1E40AF]" x-text="item.dept"></span>
                                <span class="text-[10px] text-[#64748B] truncate" x-text="item.actor"></span>
                            </div>
                            <p class="text-xs font-bold text-[#0F172A] truncate" x-text="item.title"></p>
                            <p class="text-[11px] text-[#64748B] truncate" x-text="item.detail"></p>
                        </div>
                        <span class="shrink-0 text-[10px] font-mono text-[#64748B] whitespace-nowrap" x-text="item.time"></span>
                    </a>
                </template>
            </div>
        </section>

        {{-- Department Operations & Low Stock --}}
        <div class="erp-dept">
            @foreach ($departments as $name => $rows)
                <article>
                    <h3>{{ $name }}</h3>
                    <dl>
                        @forelse ($rows as $label => $value)
                            <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                        @empty
                            <div><dt class="text-slate-400">No records yet</dt></div>
                        @endforelse
                    </dl>
                </article>
            @endforeach
            <article>
                <h3 class="flex items-center justify-between">
                    <span>Low Stock Alerts</span>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700">{{ collect($lowStockItems)->count() }}</span>
                </h3>
                <dl>
                    @forelse (collect($lowStockItems)->take(6) as $item)
                        <div class="items-center">
                            <dt class="truncate">{{ $item->name }}</dt>
                            <dd class="flex items-center gap-2 shrink-0">
                                <span class="text-rose-600">{{ number_format($item->total_stock) }}</span>
                                @if (Route::has('purchases.create'))
                                    <a href="{{ route('purchases.create', ['product_id' => $item->id]) }}" class="text-[11px] font-semibold text-[#1E40AF] hover:underline">Order</a>
                                @endif
                            </dd>
                        </div>
                    @empty
                        <div><dt class="text-emerald-700 font-medium">All items above reorder level</dt></div>
                    @endforelse
                </dl>
            </article>
        </div>
    </div>

    <script>
        window.jmclLiveActivity = function () {
            return {
                feed: [],
                lastSig: '',
                deptFilter: 'All',
                updatedAt: @json(now()->format('H:i:s')),
                loading: true,
                init() {
                    this.loadFeed();
                    setInterval(() => { if (!document.hidden) this.loadFeed(); }, 5000);
                },
                async loadFeed() {
                    try {
                        const res = await fetch(@json(route('dashboard.live-pulse')), { headers: { 'Accept': 'application/json' } });
                        if (!res.ok) return;
                        const d = await res.json();
                        const next = d.liveFeed || [];
                        const sig = JSON.stringify(next.map(i => i.title + i.ts));
                        if (sig !== this.lastSig) {
                            this.lastSig = sig;
                            this.feed = next;
                        }
                        this.updatedAt = d.updatedAt || this.updatedAt;
                    } catch {}
                    this.loading = false;
                },
                get filteredFeed() {
                    if (this.deptFilter === 'All') return this.feed;
                    return this.feed.filter(i => i.dept.toLowerCase().includes(this.deptFilter.toLowerCase()));
                }
            };
        };

        document.addEventListener('DOMContentLoaded', () => {
            const run = document.getElementById('ai-run'), out = document.getElementById('ai-out');
            run.onclick = async () => {
                run.disabled = true; out.textContent = 'Preparing summary…';
                try {
                    const res = await fetch(@json(route('dashboard.ai-summary')), { method: 'POST', headers: {
                        'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } });
                    const body = await res.json();
                    out.textContent = body.summary || body.message || 'The summary could not be created.';
                } catch { out.textContent = 'Connection failed. Please try again.'; }
                run.disabled = false;
            };
            if (!window.Chart) return;
            const cur = @json($cur);
            const months = @json($chartMonths), sales = @json($salesChartData), buys = @json($purchasesChartData);
            const catLabels = @json($chartCats->pluck('name')->values());
            const catVals = @json($chartCats->pluck('val')->values());
            const activeSym = () => (window.jmclCurrencySymbol ? window.jmclCurrencySymbol() : cur);
            const convArr = arr => (window.jmclGetCurrency && window.jmclGetCurrency() === 'USD')
                ? arr.map(v => Math.round((Number(v || 0) / (window.jmclGetRate() || 120)) * 100) / 100)
                : arr;

            const trade = new Chart(document.getElementById('trade'), {
                type: 'bar',
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: { callbacks: { label: ctx => ctx.dataset.label + ': ' + activeSym() + Number(ctx.raw || 0).toLocaleString() } }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { callback: v => activeSym() + Number(v).toLocaleString() } }
                    }
                },
                data: {
                    labels: months,
                    datasets: [
                        { label: 'Sales', data: convArr(sales), backgroundColor: '#1E40AF', borderRadius: 5 },
                        { label: 'Purchases', data: convArr(buys), backgroundColor: '#D97706', borderRadius: 5 }
                    ]
                }
            });
            const catsChart = new Chart(document.getElementById('cats'), {
                type: 'doughnut',
                options: {
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: ctx => ctx.label + ': ' + activeSym() + Number(ctx.raw || 0).toLocaleString() } }
                    }
                },
                data: {
                    labels: catLabels,
                    datasets: [{ data: convArr(catVals), backgroundColor: @json($catColors), borderWidth: 1 }]
                }
            });
            let activeMonthsCount = 12;
            document.querySelectorAll('.erp-range button').forEach(b => b.onclick = () => {
                activeMonthsCount = Number(b.dataset.n);
                const n = -activeMonthsCount;
                trade.data.labels = months.slice(n);
                [sales, buys].forEach((d, i) => trade.data.datasets[i].data = convArr(d.slice(n)));
                trade.update();
                document.querySelectorAll('.erp-range button').forEach(x => x.classList.toggle('on', x === b));
            });

            window.addEventListener('currency-changed', () => {
                const n = -activeMonthsCount;
                trade.data.datasets[0].data = convArr(sales.slice(n));
                trade.data.datasets[1].data = convArr(buys.slice(n));
                trade.update();
                catsChart.data.datasets[0].data = convArr(catVals);
                catsChart.update();
            });

            setInterval(async () => {
                if (document.hidden) return;
                try {
                    const res = await fetch(@json(route('dashboard.live-pulse')), { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const d = await res.json();
                    const vals = [cur + d.totalSales, cur + d.totalStockValue, d.pendingPurchasesCount, cur + d.pendingSupplierPayments];
                    document.querySelectorAll('[data-kpi-idx]').forEach(el => {
                        const i = Number(el.dataset.kpiIdx);
                        if (vals[i] !== undefined) el.textContent = vals[i];
                    });
                    if (window.jmclApplyCurrency) window.jmclApplyCurrency();
                } catch {}
            }, 30000);
        });
    </script>
</x-app-layout>
