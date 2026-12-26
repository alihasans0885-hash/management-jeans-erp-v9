<x-app-layout>
    <x-slot name="title">Executive Dashboard</x-slot>
    @php
        $cur = $org['currency_symbol'] ?? '৳';
        $kpis = [
            ['Total Sales', $cur.number_format($totalSales), $cur.number_format($currentMonthSales).' this month', 'sales.index', 'receipt', ($salesGrowth ?? 0) != 0 ? (($salesGrowth > 0 ? '+' : '').$salesGrowth.'% MoM') : null, ($salesGrowth ?? 0) >= 0],
            ['Stock Valuation', $cur.number_format($totalStockValue), number_format($totalInventoryUnits).' units in store', 'inventory.index', 'package', null, true],
            ['Pending Purchases', number_format($pendingPurchasesCount), $cur.number_format($pendingPurchasesAmount).' awaiting receipt', 'purchases.index', 'shopping-bag', null, true],
            ['Supplier Payables', $cur.number_format($pendingSupplierPayments), 'Accounts payable', 'suppliers.index', 'wallet', null, false],
        ];
    @endphp

    <div class="erp-dash space-y-6">
        {{-- Executive Header & Smart Quick Action Center --}}
        <div class="erp-title">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#315ECA]">Executive Control</span>
                    <span class="text-[#E6EAF0]">/</span>
                    <span class="text-[11px] font-medium text-[#748096]">{{ now()->format('l, d F Y') }}</span>
                </div>
                <h2 class="mt-0.5">{{ __('Factory Executive Dashboard') }}</h2>
            </div>
            <nav>
                @if (Route::has('production.create'))
                    <a class="main inline-flex items-center gap-1.5" href="{{ route('production.create') }}">
                        <i data-lucide="factory" class="w-3.5 h-3.5"></i> {{ __('New Production Order') }}
                    </a>
                @endif
                @if (Route::has('purchases.create'))
                    <a class="inline-flex items-center gap-1.5" href="{{ route('purchases.create') }}">
                        <i data-lucide="shopping-bag" class="w-3.5 h-3.5 text-[#E6A23C]"></i> {{ __('New Purchase') }}
                    </a>
                @endif
                @if (Route::has('sales.create'))
                    <a class="inline-flex items-center gap-1.5" href="{{ route('sales.create') }}">
                        <i data-lucide="receipt" class="w-3.5 h-3.5 text-[#159B72]"></i> {{ __('New Sale') }}
                    </a>
                @endif
                @if (Route::has('requisitions.create'))
                    <a class="inline-flex items-center gap-1.5" href="{{ route('requisitions.create') }}">
                        <i data-lucide="clipboard-list" class="w-3.5 h-3.5 text-[#315ECA]"></i> Create Requisition
                    </a>
                @endif
                @if (Route::has('inventory.index'))
                    <a class="inline-flex items-center gap-1.5" href="{{ route('inventory.index') }}">
                        <i data-lucide="sliders" class="w-3.5 h-3.5 text-[#748096]"></i> Stock Adjustment
                    </a>
                @endif
                @if (Route::has('barcodes.labels'))
                    <a class="inline-flex items-center gap-1.5" href="{{ route('barcodes.labels') }}">
                        <i data-lucide="qr-code" class="w-3.5 h-3.5 text-[#315ECA]"></i> {{ __('QR & Labels') }}
                    </a>
                @endif
            </nav>
        </div>

        {{-- Executive KPI Cards --}}
        <div class="erp-kpi">
            @foreach ($kpis as $idx => [$label, $value, $note, $route, $icon, $delta, $positive])
                <a href="{{ route($route) }}" class="group">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-xs font-semibold text-[#748096]">{{ __($label) }}</span>
                        <i data-lucide="{{ $icon }}"></i>
                    </div>
                    <div class="flex items-baseline justify-between gap-2">
                        <strong data-kpi-idx="{{ $idx }}">{{ $value }}</strong>
                        @if($delta)
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $positive ? 'bg-emerald-50 text-[#159B72]' : 'bg-rose-50 text-[#D94B55]' }}">{{ $delta }}</span>
                        @endif
                    </div>
                    <small class="flex items-center justify-between mt-1.5">
                        <span>{{ $note }}</span>
                        <span class="text-[#315ECA] font-semibold opacity-0 group-hover:opacity-100 transition">&rarr;</span>
                    </small>
                </a>
            @endforeach
        </div>

        {{-- Quick Entry & Operations Brief --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-start">
            <section class="lg:col-span-2 bg-white rounded-xl border border-[#E6EAF0] p-5 shadow-xs"
                     x-data="{
                         mode: 'production',
                         entryText: '',
                         selectedProductId: null,
                         department: 'Cutting',
                         suggestions: [],
                         submitting: false,
                         statusMsg: '',
                         statusUrl: '',
                         statusOk: true,
                         timer: null,
                         fetchSuggestions() {
                             clearTimeout(this.timer);
                             this.selectedProductId = null;
                             const q = this.entryText.split(/\s*(?:x|\*|:|\+|->)\s*/i)[0].trim();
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
                             this.selectedProductId = item.id || null;
                             this.entryText = code + ' x ';
                             this.suggestions = [];
                             this.$nextTick(() => this.$refs.quickInput.focus());
                         },
                         async submitQuick() {
                             if (this.submitting) return;
                             if (!this.entryText.trim()) {
                                 this.statusOk = false;
                                 this.statusUrl = '';
                                 this.statusMsg = 'Please enter a product or SKU with quantity, e.g. FAB-DNM-STR-125 x 50';
                                 this.$nextTick(() => this.$refs.quickInput.focus());
                                 return;
                             }
                             this.submitting = true;
                             this.statusMsg = '';
                             this.statusUrl = '';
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
                                 const data = await res.json().catch(() => ({ ok: false, message: 'Server returned an unexpected response.' }));
                                 this.statusOk = !!(res.ok && data.ok);
                                 this.statusMsg = data.message || (res.ok ? 'Entry processed.' : 'Validation failed.');
                                 if (res.ok && data.ok && data.entry) {
                                     this.entryText = '';
                                     this.selectedProductId = null;
                                     this.statusUrl = data.entry.url || '';
                                     window.dispatchEvent(new CustomEvent('notify', { detail: { id: Date.now(), type: 'success', message: data.message } }));
                                     setTimeout(() => window.location.reload(), 2000);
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
                        <h3 class="text-sm font-bold text-[#172033]">{{ __('Quick Entry') }}</h3>
                        <p class="text-xs text-[#748096]">Type item &amp; qty, e.g. <code class="px-1.5 py-0.5 rounded bg-slate-100 text-[#172033]">SKU-001 x 250</code> or <code class="px-1.5 py-0.5 rounded bg-slate-100 text-[#172033]">Denim x 100 -&gt; Sewing</code></p>
                    </div>
                    <div class="flex items-center gap-1 bg-[#F5F7FB] p-1 rounded-lg border border-[#E6EAF0] text-xs font-semibold">
                        <button type="button" @click="mode = 'production'" :class="mode === 'production' ? 'erp-btn-indigo shadow-2xs' : 'text-[#748096] hover:text-[#172033]'" class="px-2.5 py-1 rounded-md transition">{{ __('Production') }}</button>
                        <button type="button" @click="mode = 'store'" :class="mode === 'store' ? 'erp-btn-indigo shadow-2xs' : 'text-[#748096] hover:text-[#172033]'" class="px-2.5 py-1 rounded-md transition">{{ __('Store Issue') }}</button>
                        <button type="button" @click="mode = 'stock'" :class="mode === 'stock' ? 'erp-btn-gold shadow-2xs' : 'text-[#748096] hover:text-[#172033]'" class="px-2.5 py-1 rounded-md transition">{{ __('Stock Add') }}</button>
                    </div>
                </div>

                <form @submit.prevent="submitQuick()" class="relative flex flex-col sm:flex-row gap-2">
                    <div class="relative flex-1">
                        <input x-ref="quickInput" type="text" x-model="entryText" @input="fetchSuggestions()"
                               :placeholder="mode === 'production' ? 'Product / SKU x Qty...' : (mode === 'store' ? 'Item x Qty -> Department...' : 'Product / SKU x Qty...')"
                               class="w-full py-2 px-3 rounded-lg border border-[#E6EAF0] bg-[#F5F7FB] text-xs font-medium text-[#172033] focus:bg-white">
                        <div x-show="suggestions.length > 0" x-cloak @click.away="suggestions = []"
                             class="absolute left-0 right-0 mt-1 bg-white rounded-lg shadow-lg border border-[#E6EAF0] z-30 overflow-hidden">
                            <template x-for="(s, i) in suggestions" :key="i">
                                <button type="button" @click="pickSuggestion(s)" class="w-full text-left px-3 py-2 hover:bg-[#F5F7FB] flex items-center justify-between text-xs border-b border-slate-100 last:border-0">
                                    <span class="font-semibold text-[#172033]" x-text="s.title"></span>
                                    <span class="text-[11px] text-[#748096] font-mono" x-text="s.meta"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                    <select x-show="mode === 'store'" x-model="department" x-cloak class="sm:w-32 py-2 px-2.5 rounded-lg border border-[#E6EAF0] bg-[#F5F7FB] text-xs font-semibold text-[#172033]">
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

                <div class="mt-2 flex flex-wrap items-center gap-1.5 text-[11px]">
                    <span class="text-[#748096] font-medium">Quick fill:</span>
                    @foreach(\App\Models\Product::select('id', 'sku', 'name')->limit(3)->get() as $qp)
                        <button type="button"
                                @click="selectedProductId = {{ $qp->id }}; entryText = '{{ $qp->sku }} x 10'; statusMsg = ''; $nextTick(() => $refs.quickInput.focus())"
                                class="px-2 py-0.5 rounded-md bg-[#F5F7FB] hover:bg-[#EFF6FF] border border-[#E6EAF0] hover:border-[#315ECA] text-[#172033] font-mono text-[10px] transition"
                                title="{{ $qp->name }}">
                            {{ $qp->sku }}
                        </button>
                    @endforeach
                </div>

                <div x-show="statusMsg" x-cloak class="mt-2.5 flex items-center justify-between gap-2 text-xs font-medium px-3 py-2 rounded-lg border"
                     :class="statusOk ? 'bg-emerald-50 border-emerald-200 text-[#159B72]' : 'bg-rose-50 border-rose-200 text-[#D94B55]'">
                    <span x-text="statusMsg"></span>
                    <a x-show="statusOk && statusUrl" :href="statusUrl" class="shrink-0 font-bold underline hover:opacity-80">View Entry &rarr;</a>
                </div>
            </section>

            {{-- Operations Brief (Executive Intelligence Card) --}}
            <section class="erp-ai flex flex-col justify-between gap-3" x-data="jmclOpsBrief()">
                <header>
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-7 h-7 rounded-lg bg-[#EFF6FF] text-[#315ECA] flex items-center justify-center shrink-0">
                            <i data-lucide="sparkles" class="w-4 h-4"></i>
                        </span>
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-[#172033] leading-tight">{{ __('Operations Brief') }}</h3>
                            <span class="text-[10px] font-semibold text-[#748096]" x-text="brief ? (brief.source + ' • ' + brief.generated_at) : 'Live ERP Intelligence'"></span>
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" x-show="brief" x-cloak @click="copyBrief()"
                                style="background:#F5F7FB;color:#172033;border:1px solid #E6EAF0;"
                                class="px-2.5 py-1.5 rounded-lg text-[11px] font-semibold hover:bg-slate-100 transition">
                            <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                        </button>
                        <button type="button" id="ai-run" @click="generate()" :disabled="loading" class="flex items-center gap-1.5">
                            <span x-text="loading ? 'Analyzing...' : (brief ? 'Refresh' : '{{ __('Generate Summary') }}')"></span>
                        </button>
                    </div>
                </header>

                <template x-if="error">
                    <div class="text-xs font-medium text-[#D94B55] bg-rose-50 border border-rose-200 p-3 rounded-lg" x-text="error"></div>
                </template>

                <template x-if="!brief && !error">
                    <div id="ai-out" class="text-xs text-[#748096] bg-[#F5F7FB] p-3.5 rounded-lg border border-dashed border-[#CBD5E1] leading-relaxed">
                        Click <strong class="text-[#172033]">Generate Summary</strong> for an instant executive brief covering sales, production efficiency, QC rejection, low stock, and cash flow risks.
                    </div>
                </template>

                <template x-if="brief && !error">
                    <div id="ai-out" class="space-y-2.5 text-xs">
                        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 xl:grid-cols-4 gap-1.5">
                            <template x-for="(m, idx) in brief.metrics" :key="idx">
                                <div class="px-2.5 py-1.5 rounded-lg bg-[#F5F7FB] border border-[#E6EAF0]">
                                    <span class="block text-[9.5px] font-semibold uppercase tracking-wide text-[#748096]" x-text="m.label"></span>
                                    <strong class="text-xs font-bold text-[#172033]" x-text="m.value"></strong>
                                </div>
                            </template>
                        </div>

                        <div class="p-2.5 rounded-lg bg-[#F5F7FB] border border-[#E6EAF0] text-[#172033] leading-relaxed" x-text="brief.overview"></div>

                        <div class="space-y-1">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#E6A23C]">Key Risks</span>
                            <template x-for="(r, rIdx) in brief.risks" :key="rIdx">
                                <div class="flex items-start gap-1.5 text-[11px] text-[#172033]">
                                    <span class="mt-1 w-1.5 h-1.5 rounded-full bg-[#E6A23C] shrink-0"></span>
                                    <span x-text="r"></span>
                                </div>
                            </template>
                        </div>

                        <div class="space-y-1 pt-1 border-t border-[#E6EAF0]">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#159B72]">Recommended Actions</span>
                            <template x-for="(a, aIdx) in brief.actions" :key="aIdx">
                                <div class="flex items-start gap-1.5 text-[11px] text-[#172033]">
                                    <span class="font-bold text-[#159B72] shrink-0" x-text="(aIdx + 1) + '.'"></span>
                                    <span x-text="a"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </section>
        </div>

        {{-- Industrial Production Pipeline --}}
        <section class="erp-flow">
            <header>
                <div>
                    <h3 class="text-sm font-bold text-[#172033]">{{ __('Production Pipeline') }}</h3>
                    <p class="text-[11px] text-[#748096]">End-to-end garment workflow from fabric cutting to buyer delivery</p>
                </div>
                <div class="flex items-center gap-3 ml-auto text-xs">
                    <span class="px-2.5 py-1 rounded-md bg-[#F5F7FB] border border-[#E6EAF0] text-[#748096]">
                        Target Achieved: <strong class="text-[#172033]">{{ $efficiency === null ? 'No data' : $efficiency.'%' }}</strong>
                    </span>
                    <span class="px-2.5 py-1 rounded-md bg-[#F5F7FB] border border-[#E6EAF0] text-[#748096]">
                        QC Rejection: <strong class="text-[#172033]">{{ $rejectRate === null ? 'No data' : $rejectRate.'%' }}</strong>
                    </span>
                </div>
            </header>
            <ol>
                @foreach ($pipeline as $sIdx => [$label, $count, $note, $route])
                    <li>
                        <a @if (Route::has($route)) href="{{ route($route) }}" @endif>
                            <span class="flex items-center justify-between">
                                <span>{{ $sIdx + 1 }}. {{ $label }}</span>
                                <span class="w-2 h-2 rounded-full {{ $count > 0 ? 'bg-[#159B72]' : 'bg-slate-300' }}"></span>
                            </span>
                            <strong>{{ number_format($count) }}</strong>
                            <small>{{ $note }}</small>
                        </a>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Executive Business Analytics (4 Real Data Charts) --}}
        @php
            $sortedCats = collect($categoriesStock)->sortByDesc('stock_valuation')->values();
            $topCats = $sortedCats->take(5);
            $otherVal = (float) $sortedCats->slice(5)->sum('stock_valuation');
            $chartCats = $topCats->map(fn($c) => ['name' => $c->name, 'val' => (float) $c->stock_valuation])->values();
            if ($otherVal > 0) {
                $chartCats->push(['name' => 'Other Categories', 'val' => $otherVal]);
            }
            $catColors = ['#101C32', '#315ECA', '#3B82F6', '#E6A23C', '#159B72', '#94A3B8'];
            $catGrandTotal = max(1, (float) $chartCats->sum('val'));
        @endphp
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            {{-- A. Sales vs Purchases --}}
            <article class="lg:col-span-2 bg-white rounded-xl border border-[#E6EAF0] p-5 shadow-xs min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div>
                        <h3 class="text-sm font-bold text-[#172033]">Sales vs Purchases</h3>
                        <p class="text-xs text-[#748096]">Monthly transaction revenue against procurement</p>
                    </div>
                    <div class="erp-range">
                        <button type="button" data-n="6">6M</button>
                        <button type="button" data-n="12" class="on">12M</button>
                    </div>
                </div>
                <div class="relative h-64"><canvas id="trade"></canvas></div>
            </article>

            {{-- B. Stock by Category --}}
            <article class="bg-white rounded-xl border border-[#E6EAF0] p-5 shadow-xs flex flex-col justify-between min-w-0">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <div>
                        <h3 class="text-sm font-bold text-[#172033]">Stock by Category</h3>
                        <p class="text-xs text-[#748096]">Top inventory valuation breakdown</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#F5F7FB] text-[#315ECA] border border-[#E6EAF0]">{{ $chartCats->count() }} Groups</span>
                </div>
                <div class="relative h-36 my-1 flex items-center justify-center">
                    <canvas id="cats"></canvas>
                    <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-[#748096]">Total</span>
                        <strong class="text-sm font-extrabold text-[#172033] font-mono">{{ $cur }}{{ number_format($catGrandTotal) }}</strong>
                    </div>
                </div>
                <ul class="mt-3 space-y-2.5 text-xs border-t border-[#E6EAF0] pt-3">
                    @foreach($chartCats as $ci => $cc)
                        @php
                            $pct = round(($cc['val'] / $catGrandTotal) * 100, 1);
                            $barColor = $catColors[$ci % count($catColors)];
                        @endphp
                        <li class="space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="flex items-center gap-2 min-w-0">
                                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background: {{ $barColor }}"></span>
                                    <span class="truncate text-[#172033] font-semibold">{{ $cc['name'] }}</span>
                                </span>
                                <span class="shrink-0 font-mono font-bold text-[#172033]">
                                    {{ $cur }}{{ number_format($cc['val']) }}
                                    <span class="text-[10px] font-semibold text-[#748096]">({{ $pct }}%)</span>
                                </span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-[#F5F7FB] overflow-hidden">
                                <div class="h-full rounded-full" style="width: {{ max(2, $pct) }}%; background: {{ $barColor }};"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </article>

            {{-- C. Inventory Movement Trend --}}
            <article class="lg:col-span-2 bg-white rounded-xl border border-[#E6EAF0] p-5 shadow-xs min-w-0">
                <div class="mb-3">
                    <h3 class="text-sm font-bold text-[#172033]">Inventory Movement Trend</h3>
                    <p class="text-xs text-[#748096]">Monthly net stock-in vs stock-out unit flow</p>
                </div>
                <div class="relative h-56"><canvas id="invTrend"></canvas></div>
            </article>

            {{-- D. Pipeline Stage Workload --}}
            <article class="bg-white rounded-xl border border-[#E6EAF0] p-5 shadow-xs min-w-0">
                <div class="mb-3">
                    <h3 class="text-sm font-bold text-[#172033]">Department Workload</h3>
                    <p class="text-xs text-[#748096]">Active jobs across production stages</p>
                </div>
                <div class="relative h-56"><canvas id="stageChart"></canvas></div>
            </article>
        </div>

        {{-- Live Cross-Department Activity Feed --}}
        <section class="bg-white rounded-xl border border-[#E6EAF0] p-5 shadow-xs"
                 x-data="jmclLiveActivity()"
                 x-init="init()">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-[#159B72]"></span>
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-[#172033]">{{ __('Live Department Activity') }}</h3>
                        <p class="text-[11px] text-[#748096]">Real-time operational feed across all departments &bull; Synced <span class="font-mono" x-text="updatedAt"></span></p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-1 text-[11px] font-semibold">
                    <template x-for="tab in ['All', 'Store', 'Warehouse', 'Production', 'Purchase', 'Sales', 'Accounts', 'IT', 'HR', 'Admin']" :key="tab">
                        <button type="button" @click="deptFilter = tab"
                                :class="deptFilter === tab ? 'erp-btn-indigo' : 'bg-[#F5F7FB] text-[#748096] border border-[#E6EAF0] hover:text-[#172033]'"
                                class="px-2.5 py-1 rounded-md transition" x-text="tab"></button>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2.5">
                <template x-if="loading && feed.length === 0">
                    <div class="col-span-full py-6 text-center text-xs text-[#748096]">Loading live department activity...</div>
                </template>
                <template x-for="(item, idx) in filteredFeed" :key="item.title + '_' + item.ts + '_' + idx">
                    <a :href="item.url" class="flex items-start justify-between gap-3 p-3 rounded-lg border border-[#E6EAF0] bg-[#F5F7FB] hover:bg-white hover:border-[#315ECA] transition">
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5 mb-1">
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-[#EFF6FF] text-[#315ECA]" x-text="item.dept"></span>
                                <span class="text-[10px] text-[#748096] truncate" x-text="item.actor"></span>
                            </div>
                            <p class="text-xs font-bold text-[#172033] truncate" x-text="item.title"></p>
                            <p class="text-[11px] text-[#748096] truncate" x-text="item.detail"></p>
                        </div>
                        <span class="shrink-0 text-[10px] font-mono text-[#748096] whitespace-nowrap" x-text="item.time"></span>
                    </a>
                </template>
            </div>
        </section>

        {{-- Department Performance Overview & Low Stock Alerts --}}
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
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-amber-50 text-[#E6A23C]">{{ collect($lowStockItems)->count() }}</span>
                </h3>
                <dl>
                    @forelse (collect($lowStockItems)->take(6) as $item)
                        <div class="items-center">
                            <dt class="truncate">{{ $item->name }}</dt>
                            <dd class="flex items-center gap-2 shrink-0">
                                <span class="text-[#D94B55]">{{ number_format($item->total_stock) }}</span>
                                @if (Route::has('purchases.create'))
                                    <a href="{{ route('purchases.create', ['product_id' => $item->id]) }}" class="text-[11px] font-semibold text-[#315ECA] hover:underline">Order</a>
                                @endif
                            </dd>
                        </div>
                    @empty
                        <div><dt class="text-[#159B72] font-medium">All items above reorder level</dt></div>
                    @endforelse
                </dl>
            </article>
        </div>
    </div>

    <script>
        window.jmclOpsBrief = function () {
            return {
                loading: false,
                error: '',
                plain: '',
                brief: null,
                copied: false,
                async generate() {
                    if (this.loading) return;
                    this.loading = true;
                    this.error = '';
                    try {
                        const res = await fetch(@json(route('dashboard.ai-summary')), {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                            }
                        });
                        const body = await res.json().catch(() => ({}));
                        if (!res.ok) {
                            this.error = body.message || 'Could not generate operations brief.';
                        } else {
                            const wasRefresh = !!this.brief;
                            this.plain = body.summary || '';
                            this.brief = body.brief || null;
                            if (wasRefresh && this.brief) {
                                window.dispatchEvent(new CustomEvent('notify', { detail: { id: Date.now(), type: 'info', message: 'Operations brief refreshed (' + this.brief.generated_at + ')' } }));
                            }
                        }
                    } catch {
                        this.error = 'Connection failed. Please try again.';
                    }
                    this.loading = false;
                },
                async copyBrief() {
                    if (!this.plain) return;
                    try {
                        await navigator.clipboard.writeText(this.plain);
                        this.copied = true;
                        setTimeout(() => this.copied = false, 1800);
                    } catch {}
                }
            };
        };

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
            if (!window.Chart) return;
            const cur = @json($cur);
            const months = @json($chartMonths), sales = @json($salesChartData), buys = @json($purchasesChartData);
            const invTrend = @json($inventoryTrendData ?? []);
            const catLabels = @json($chartCats->pluck('name')->values());
            const catVals = @json($chartCats->pluck('val')->values());
            const stageLabels = @json(collect($pipeline)->pluck(0)->values());
            const stageCounts = @json(collect($pipeline)->pluck(1)->values());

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
                    scales: { y: { beginAtZero: true, ticks: { callback: v => activeSym() + Number(v).toLocaleString() } } }
                },
                data: {
                    labels: months,
                    datasets: [
                        { label: 'Sales', data: convArr(sales), backgroundColor: '#315ECA', borderRadius: 4 },
                        { label: 'Purchases', data: convArr(buys), backgroundColor: '#E6A23C', borderRadius: 4 }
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

            new Chart(document.getElementById('invTrend'), {
                type: 'line',
                options: {
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                },
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Net Units',
                        data: invTrend,
                        borderColor: '#159B72',
                        backgroundColor: 'rgba(21, 155, 114, 0.10)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 3
                    }]
                }
            });

            new Chart(document.getElementById('stageChart'), {
                type: 'bar',
                options: {
                    indexAxis: 'y',
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
                },
                data: {
                    labels: stageLabels,
                    datasets: [{ label: 'Jobs', data: stageCounts, backgroundColor: '#172641', borderRadius: 4 }]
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

            // Subtle enterprise motion: SpotlightCard pointer glow + KPI/Pipeline CountUp
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (!reduceMotion && window.matchMedia('(pointer: fine)').matches) {
                document.querySelectorAll('.erp-kpi a, .erp-flow a[href], .erp-dept article').forEach((card) => {
                    card.addEventListener('pointermove', (e) => {
                        const r = card.getBoundingClientRect();
                        card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                        card.style.setProperty('--my', (e.clientY - r.top) + 'px');
                    });
                });
            }
            if (!reduceMotion) {
                document.querySelectorAll('.erp-kpi strong, .erp-flow strong').forEach((el) => {
                    const raw = el.textContent.trim();
                    const m = raw.match(/^([^0-9.-]*)([0-9][0-9,]*(?:\.[0-9]+)?)(.*)$/);
                    if (!m) return;
                    const prefix = m[1] || '', numStr = m[2], suffix = m[3] || '';
                    const target = parseFloat(numStr.replace(/,/g, ''));
                    if (!isFinite(target) || target === 0) return;
                    const decimals = (numStr.split('.')[1] || '').length;
                    const start = performance.now(), duration = 560;
                    const tick = (now) => {
                        const p = Math.min(1, (now - start) / duration);
                        const eased = 1 - Math.pow(1 - p, 3);
                        const val = target * eased;
                        el.textContent = prefix + val.toLocaleString('en-US', {
                            minimumFractionDigits: decimals,
                            maximumFractionDigits: decimals
                        }) + suffix;
                        if (p < 1) requestAnimationFrame(tick);
                        else {
                            el.textContent = raw;
                            if (window.jmclApplyCurrency) window.jmclApplyCurrency();
                        }
                    };
                    requestAnimationFrame(tick);
                });
            }
        });
    </script>
</x-app-layout>
