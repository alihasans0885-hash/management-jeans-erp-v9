<x-app-layout>
    <x-slot name="title">{{ $name }} dashboard</x-slot>
    <div class="erp-dash space-y-5" x-data="{ q: @js($search ?? '') }">
        <div class="erp-title">
            <div>
                <h2>{{ $name }} dashboard</h2>
                <p class="text-xs text-[#748096]">{{ now()->format('l, d F Y') }}</p>
            </div>
            @if(strtolower($name) === 'it')
                <nav>
                    <a class="main" href="{{ route('it_assets.index') }}">IT Assets</a>
                    <a href="{{ route('maintenance.index') }}">Maintenance</a>
                    <a href="{{ route('services.index') }}">Support Tickets</a>
                    <a href="{{ route('requisitions.create') }}">New Requisition</a>
                    <a href="{{ route('purchases.create') }}">IT Purchase</a>
                </nav>
            @endif
        </div>

        {{-- Compact Department Search & Period Filter Bar --}}
        <form method="GET" action="{{ route('department.dashboard', $departmentKey) }}"
              class="bg-white rounded-xl border border-[#E6EAF0] px-4 py-2.5 shadow-xs flex flex-wrap items-center justify-between gap-3">
            <div class="relative flex-1 min-w-[200px] max-w-sm">
                <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-[#748096]">
                    <i data-lucide="search" class="w-3.5 h-3.5"></i>
                </span>
                <input type="text" name="search" x-model="q" placeholder="Search {{ $name }} records..."
                       class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-[#E6EAF0] bg-[#F5F7FB] text-xs font-medium text-[#172033]">
            </div>
            <div class="flex flex-wrap items-center gap-1.5 text-xs font-semibold">
                <span class="text-[11px] text-[#748096] mr-1">Period:</span>
                @foreach(['all' => 'All Time', 'month' => 'This Month', '3m' => '3M', '6m' => '6M'] as $pk => $plabel)
                    <button type="submit" name="period" value="{{ $pk }}"
                            class="px-2.5 py-1 rounded-md border transition {{ ($period ?? 'all') === $pk ? 'erp-btn-indigo border-transparent' : 'bg-[#F5F7FB] text-[#748096] border-[#E6EAF0] hover:text-[#172033]' }}">
                        {{ $plabel }}
                    </button>
                @endforeach
            </div>
        </form>

        <div class="erp-kpi">
            @foreach ($kpis as $label => $value)
                <a><span>{{ $label }}</span><strong>{{ $value }}</strong></a>
            @endforeach
        </div>

        @if ($chart)
            <div class="erp-charts">
                <article><h3>{{ $chartTitle }}</h3><div><canvas id="dept"></canvas></div></article>
                <div class="erp-dept">
                    <article>
                        <h3 class="flex items-center justify-between">
                            <span>{{ $listTitle }}</span>
                            <span x-show="q.trim().length > 0" x-cloak class="text-[10px] font-semibold text-[#315ECA]">Filtered</span>
                        </h3>
                        <dl>
                            @forelse ($list as $label => $value)
                                <div x-show="!q.trim() || @js(strtolower($label.' '.$value)).includes(q.trim().toLowerCase())">
                                    <dt>{{ $label }}</dt>
                                    <dd>{{ $value }}</dd>
                                </div>
                            @empty
                                <div><dt>No records yet</dt></div>
                            @endforelse
                        </dl>
                    </article>
                </div>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', () => window.Chart && new Chart(document.getElementById('dept'), {
                    type: 'bar', options: { maintainAspectRatio: false, plugins: { legend: { display: false } } },
                    data: { labels: @json($chart[0]), datasets: [{ data: @json($chart[1]), backgroundColor: '#315ECA', borderRadius: 6 }] }
                }));
            </script>
        @endif
    </div>
</x-app-layout>
