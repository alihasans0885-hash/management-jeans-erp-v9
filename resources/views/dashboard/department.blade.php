<x-app-layout>
    <x-slot name="title">{{ $name }} dashboard</x-slot>
    <div class="erp-dash">
        <div class="erp-title"><div><h2>{{ $name }} dashboard</h2><p>{{ now()->format('l, d F Y') }}</p></div></div>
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
