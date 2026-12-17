<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
    @php
        $cur = $org['currency_symbol'] ?? '৳';
        $kpis = [
            ['Total Sales', $cur.number_format($totalSales), $cur.number_format($currentMonthSales).' this month', 'sales.index', 'receipt', 'Revenue & invoices'],
            ['Stock Valuation', $cur.number_format($totalStockValue), number_format($totalInventoryUnits).' units in store', 'inventory.index', 'package', 'Raw & finished goods'],
            ['Pending Purchases', number_format($pendingPurchasesCount), $cur.number_format($pendingPurchasesAmount).' awaiting receipt', 'purchases.index', 'shopping-bag', 'Inbound procurement'],
            ['Supplier Payables', $cur.number_format($pendingSupplierPayments), 'Outstanding vendor balance', 'suppliers.index', 'wallet', 'Accounts payable'],
        ];
    @endphp
    <div class="erp-dash space-y-6">
        {{-- Top Executive Header & Quick Actions --}}
        <div class="erp-title items-center">
            <div>
                <div class="flex items-center gap-2.5">
                    <h2>{{ __('Factory Executive Dashboard') }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#E7EEF9] text-[#254B85]">{{ __('Live Operations') }}</span>
                </div>
                <p class="text-xs text-[#5B6B85] mt-1">{{ now()->format('l, d F Y') }} &bull; Real-time overview of production, inventory, procurement, and finance</p>
            </div>
            <nav class="flex flex-wrap gap-2">
                @if (Route::has('production.create'))
                    <a class="main inline-flex items-center gap-1.5" href="{{ route('production.create') }}">
                        <i data-lucide="factory" class="w-4 h-4"></i> {{ __('New Production Order') }}
                    </a>
                @endif
                @if (Route::has('purchases.create'))
                    <a class="inline-flex items-center gap-1.5" href="{{ route('purchases.create') }}">
                        <i data-lucide="shopping-bag" class="w-4 h-4 text-[#D9902F]"></i> {{ __('New Purchase') }}
                    </a>
                @endif
                @if (Route::has('sales.create'))
                    <a class="inline-flex items-center gap-1.5" href="{{ route('sales.create') }}">
                        <i data-lucide="receipt" class="w-4 h-4 text-[#254B85]"></i> {{ __('New Sale') }}
                    </a>
                @endif
                @if (Route::has('barcodes.labels'))
                    <a class="inline-flex items-center gap-1.5" href="{{ route('barcodes.labels') }}">
                        <i data-lucide="qr-code" class="w-4 h-4 text-[#254B85]"></i> {{ __('QR & Labels') }}
                    </a>
                @endif
            </nav>
        </div>

        {{-- Section 1: Executive KPIs --}}
        <div>
            <div class="flex items-center justify-between mb-2.5">
                <h3 class="text-sm font-extrabold text-[#172A4A] uppercase tracking-wider">{{ __('1. Key Financial & Inventory Metrics') }}</h3>
                <span class="text-xs text-[#5B6B85]">Click any card to open its module</span>
            </div>
            <div class="erp-kpi !mb-0">
                @foreach ($kpis as $idx => [$label, $value, $note, $route, $icon, $purpose])
                    <a href="{{ route($route) }}" class="group transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <i data-lucide="{{ $icon }}"></i>
                            <span class="text-[11px] font-semibold text-[#5B6B85] bg-[#F4F7FB] px-2 py-0.5 rounded-full">{{ $purpose }}</span>
                        </div>
                        <span class="text-xs font-bold text-[#5B6B85] mt-2">{{ __($label) }}</span>
                        <strong class="text-[#172A4A]" data-kpi-idx="{{ $idx }}">{{ $value }}</strong>
                        <small class="flex items-center justify-between">
                            <span>{{ $note }}</span>
                            <span class="text-[#254B85] font-bold opacity-0 group-hover:opacity-100 transition">&rarr;</span>
                        </small>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Quick Text Entry Box (Production / Store / Stock) --}}
        <section class="bg-white rounded-2xl border border-[#DEE4EE] p-5 shadow-sm"
                 x-data="{
                     mode: 'production',
                     entryText: '',
                     selectedProductId: null,
                     department: 'Cutting',
                     suggestions: [],
                     recentEntries: [],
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
                                 this.recentEntries.unshift(data.entry);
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
                    <h3 class="text-sm font-extrabold text-[#172A4A] flex items-center gap-2">
                        <i data-lucide="zap" class="w-4 h-4 text-[#D9902F]"></i>
                        <span>{{ __('Smart Quick Text Entry (Instant Dashboard Sync)') }}</span>
                    </h3>
                    <p class="text-xs text-[#5B6B85]">Type item &amp; quantity (e.g. <code class="px-1.5 py-0.5 rounded bg-slate-100 text-[#172A4A]">SKU-001 x 250</code> or <code class="px-1.5 py-0.5 rounded bg-slate-100 text-[#172A4A]">Denim x 100 -&gt; Sewing</code>) to log directly.</p>
                </div>
                <div class="flex items-center gap-1.5 bg-[#F4F7FB] p-1 rounded-xl border border-[#DEE4EE] text-xs font-bold">
                    <button type="button" @click="mode = 'production'" :class="mode === 'production' ? 'erp-btn-indigo shadow-xs' : 'text-[#5B6B85] hover:text-[#172A4A]'" class="px-3 py-1.5 rounded-lg transition">{{ __('Production') }}</button>
                    <button type="button" @click="mode = 'store'" :class="mode === 'store' ? 'erp-btn-indigo shadow-xs' : 'text-[#5B6B85] hover:text-[#172A4A]'" class="px-3 py-1.5 rounded-lg transition">{{ __('Store Issue') }}</button>
                    <button type="button" @click="mode = 'stock'" :class="mode === 'stock' ? 'erp-btn-gold shadow-xs' : 'text-[#5B6B85] hover:text-[#172A4A]'" class="px-3 py-1.5 rounded-lg transition">{{ __('Stock Add') }}</button>
                </div>
            </div>

            <form @submit.prevent="submitQuick()" class="relative flex flex-col sm:flex-row gap-2.5">
                <div class="relative flex-1">
                    <input x-ref="quickInput" type="text" x-model="entryText" @input="fetchSuggestions()"
                           :placeholder="mode === 'production' ? 'Type product/SKU & qty, e.g. Stretch Denim x 200' : (mode === 'store' ? 'Type item, qty & dept, e.g. Rivets x 500 -> Sewing' : 'Type product/SKU & qty to add, e.g. Indigo Thread x 50')"
                           class="w-full py-2.5 px-3.5 rounded-xl border border-[#DEE4EE] bg-[#F8FAFC] text-xs font-semibold text-[#172A4A] focus:bg-white focus:ring-2 focus:ring-[#254B85]">
                    <div x-show="suggestions.length > 0" x-cloak @click.away="suggestions = []"
                         class="absolute left-0 right-0 mt-1 bg-white rounded-xl shadow-xl border border-[#DEE4EE] z-30 overflow-hidden">
                        <template x-for="(s, i) in suggestions" :key="i">
                            <button type="button" @click="pickSuggestion(s)" class="w-full text-left px-3.5 py-2 hover:bg-[#F4F7FB] flex items-center justify-between text-xs border-b border-slate-100 last:border-0">
                                <span class="font-bold text-[#172A4A]" x-text="s.title"></span>
                                <span class="text-[11px] text-[#5B6B85] font-mono" x-text="s.meta"></span>
                            </button>
                        </template>
                    </div>
                </div>
                <select x-show="mode === 'store'" x-model="department" x-cloak class="sm:w-40 py-2.5 px-3 rounded-xl border border-[#DEE4EE] bg-[#F8FAFC] text-xs font-bold text-[#172A4A]">
                    <option value="Cutting">Cutting</option>
                    <option value="Sewing">Sewing</option>
                    <option value="Washing">Washing</option>
                    <option value="Dyeing">Dyeing</option>
                    <option value="Finishing">Finishing</option>
                    <option value="Packing">Packing</option>
                </select>
                <button type="submit" :disabled="submitting" class="erp-btn-indigo px-5 py-2.5 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 disabled:opacity-60">
                    <i data-lucide="send" class="w-3.5 h-3.5"></i>
                    <span x-text="submitting ? 'Saving...' : 'Quick Entry'"></span>
                </button>
            </form>

            <div x-show="statusMsg" x-cloak class="mt-2.5 text-xs font-semibold px-3 py-2 rounded-lg" :class="statusOk ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'" x-text="statusMsg"></div>
        </section>

        {{-- Section 2: AI Operations Brief --}}
        <section class="erp-ai !mb-0">
            <header>
                <div>
                    <h3 class="flex items-center gap-2">
                        <i data-lucide="sparkles" class="w-4 h-4 text-[#D9902F]"></i>
                        {{ __('2. AI Operations Summary') }}
                    </h3>
                    <p class="!mt-0.5 text-xs text-[#5B6B85]">Instant executive brief of factory sales, procurement, stock health, and quality control.</p>
                </div>
                <button type="button" id="ai-run" class="inline-flex items-center gap-1.5 shadow-sm hover:opacity-95 transition">
                    <i data-lucide="wand-2" class="w-3.5 h-3.5"></i>
                    <span>{{ __('Generate Summary') }}</span>
                </button>
            </header>
            <p id="ai-out" aria-live="polite" class="text-sm text-[#172A4A] bg-[#F8FAFC] p-3.5 rounded-xl border border-[#DEE4EE]">Click "Generate Summary" for an instant overview of today's operations.</p>
        </section>

        {{-- Section 3: Denim Production Pipeline --}}
        <section class="erp-flow !mb-0">
            <header>
                <div>
                    <h3 class="text-white flex items-center gap-2">
                        <i data-lucide="workflow" class="w-4 h-4 text-[#D9902F]"></i>
                        {{ __('3. Denim Production Flow') }}
                    </h3>
                    <span class="text-[11px] text-slate-300">End-to-end garment manufacturing stages from cutting to finished dispatch</span>
                </div>
                <p>Target Achieved <b class="text-[#E9BD7C]">{{ $efficiency === null ? 'No data' : $efficiency.'%' }}</b></p>
                <p>QC Rejection <b class="text-[#E9BD7C]">{{ $rejectRate === null ? 'No data' : $rejectRate.'%' }}</b></p>
            </header>
            <ol>
                @foreach ($pipeline as $idx => [$label, $count, $note, $route])
                    <li>
                        <a @if (Route::has($route)) href="{{ route($route) }}" @endif class="transition">
                            <span class="flex items-center justify-between">
                                <span>{{ $idx + 1 }}. {{ $label }}</span>
                            </span>
                            <strong class="my-1">{{ number_format($count) }}</strong>
                            <small>{{ $note }}</small>
                        </a>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Section 4: Financial & Category Charts --}}
        <div>
            <div class="flex items-center justify-between mb-2.5">
                <h3 class="text-sm font-extrabold text-[#172A4A] uppercase tracking-wider">{{ __('4. Sales, Purchases & Stock Analytics') }}</h3>
                <span class="text-xs text-[#5B6B85]">Monthly comparison & category valuation</span>
            </div>
            <div class="erp-charts !mb-0">
                <article class="wide">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <div>
                            <h3>Sales vs Purchases</h3>
                            <p class="text-xs text-[#5B6B85]">Monthly revenue against raw material procurement</p>
                        </div>
                        <div class="erp-range">
                            <button type="button" data-n="6">6 months</button>
                            <button type="button" data-n="12" class="on">12 months</button>
                        </div>
                    </div>
                    <div><canvas id="trade"></canvas></div>
                </article>
                <article>
                    <div class="mb-2">
                        <h3>Stock Value by Category</h3>
                        <p class="text-xs text-[#5B6B85]">Distribution of current inventory value</p>
                    </div>
                    <div><canvas id="cats"></canvas></div>
                </article>
            </div>
        </div>

        {{-- Section 5: Departmental Breakdown & Low Stock Reorder Alerts --}}
        <div>
            <div class="flex items-center justify-between mb-2.5">
                <h3 class="text-sm font-extrabold text-[#172A4A] uppercase tracking-wider">{{ __('5. Department Operations & Low Stock Alerts') }}</h3>
                <span class="text-xs text-[#5B6B85]">Live floor metrics & items needing reorder</span>
            </div>
            <div class="erp-dept !mb-0">
                @foreach ($departments as $name => $rows)
                    <article>
                        <h3 class="flex items-center justify-between">
                            <span>{{ $name }}</span>
                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-[#E7EEF9] text-[#254B85]">Dept</span>
                        </h3>
                        <dl>
                            @forelse ($rows as $label => $value)
                                <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                            @empty
                                <div><dt class="text-slate-400">No records yet</dt></div>
                            @endforelse
                        </dl>
                    </article>
                @endforeach
                <article class="!border-t-[#D9902F]">
                    <h3 class="flex items-center justify-between">
                        <span>Low Stock Reorder Alerts</span>
                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-[#FBF0DF] text-[#9A6112]">{{ collect($lowStockItems)->count() }} items</span>
                    </h3>
                    <dl>
                        @forelse (collect($lowStockItems)->take(6) as $item)
                            <div class="items-center">
                                <dt class="truncate">{{ $item->name }}</dt>
                                <dd class="flex items-center gap-2 shrink-0">
                                    <span class="text-rose-600">{{ number_format($item->total_stock) }}</span>
                                    @if (Route::has('purchases.create'))
                                        <a href="{{ route('purchases.create', ['product_id' => $item->id]) }}" class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-[#E7EEF9] text-[#254B85] hover:bg-[#254B85] hover:text-white transition">Order</a>
                                    @endif
                                </dd>
                            </div>
                        @empty
                            <div><dt class="text-emerald-700 font-semibold">All items are above reorder level</dt></div>
                        @endforelse
                    </dl>
                </article>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const run = document.getElementById('ai-run'), out = document.getElementById('ai-out');
            run.onclick = async () => {
                run.disabled = true; out.textContent = 'Preparing executive summary…';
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
            const catLabels = @json($categoriesStock->pluck('name')->values());
            const catVals = @json($categoriesStock->pluck('stock_valuation')->values());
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
                        { label: 'Sales', data: convArr(sales), backgroundColor: '#254B85', borderRadius: 6 },
                        { label: 'Purchases', data: convArr(buys), backgroundColor: '#D9902F', borderRadius: 6 }
                    ]
                }
            });
            const catsChart = new Chart(document.getElementById('cats'), {
                type: 'doughnut',
                options: {
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: { callbacks: { label: ctx => ctx.label + ': ' + activeSym() + Number(ctx.raw || 0).toLocaleString() } }
                    }
                },
                data: {
                    labels: catLabels,
                    datasets: [{ data: convArr(catVals), backgroundColor: ['#172A4A','#254B85','#4A74B5','#8AA9D6','#D9902F','#E9BD7C'] }]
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

            // Live 30s KPI auto-sync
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
