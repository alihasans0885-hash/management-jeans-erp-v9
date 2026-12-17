<x-app-layout>
    <x-slot name="title">{{ $name }} dashboard</x-slot>
    <div class="erp-dash">
        <div class="erp-title">
            <div><h2>{{ $name }} dashboard</h2><p>{{ now()->format('l, d F Y') }}</p></div>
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
        <div class="erp-kpi">
            @foreach ($kpis as $label => $value)<a><span>{{ $label }}</span><strong>{{ $value }}</strong></a>@endforeach
        </div>
        @if ($chart)
            <div class="erp-charts">
                <article><h3>{{ $chartTitle }}</h3><div><canvas id="dept"></canvas></div></article>
                <div class="erp-dept"><article><h3>{{ $listTitle }}</h3><dl>
                    @forelse ($list as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                    @empty<div><dt>No records yet</dt></div>@endforelse
                </dl></article></div>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', () => window.Chart && new Chart(document.getElementById('dept'), {
                    type: 'bar', options: { maintainAspectRatio: false, plugins: { legend: { display: false } } },
                    data: { labels: @json($chart[0]), datasets: [{ data: @json($chart[1]), backgroundColor: '#254B85', borderRadius: 6 }] }
                }));
            </script>
        @endif
    </div>
</x-app-layout>
