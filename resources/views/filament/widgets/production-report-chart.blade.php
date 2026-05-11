<div class="fi-wi-widget">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem 1.5rem;border-bottom:1px solid rgba(201,168,76,0.15);">
        <span style="font-size:0.75rem;font-weight:600;letter-spacing:0.15em;text-transform:uppercase;color:#c9a84c;">
            PRODUCTION REPORT
        </span>
        {{ $this->lihatDetailAction() }}
        <x-filament-actions::modals />
    </div>

    @livewire(\App\Filament\Widgets\ProductionBarChart::class)
</div>

<script>
(function () {
    function updateChartColors() {
        const isDark = document.documentElement.classList.contains('dark');
        const legendColor = isDark ? '#e5d5b0' : '#3a2a0a';
        const tickColor   = isDark ? '#c8b89a' : '#6b5c3e';
        const gridColor   = isDark ? 'rgba(200,184,154,0.1)' : 'rgba(58,42,10,0.08)';

        document.querySelectorAll('canvas').forEach(function (canvas) {
            const chart = Chart.getChart(canvas);
            if (!chart) return;

            if (chart.options.plugins?.legend?.labels) {
                chart.options.plugins.legend.labels.color = legendColor;
            }

            if (chart.options.scales) {
                Object.values(chart.options.scales).forEach(function (scale) {
                    if (scale.ticks) scale.ticks.color = tickColor;
                    if (scale.grid)  scale.grid.color  = gridColor;
                });
            }

            chart.update('none');
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(updateChartColors, 800);
    });

    document.addEventListener('livewire:navigated', function () {
        setTimeout(updateChartColors, 800);
    });

    const observer = new MutationObserver(updateChartColors);
    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class']
    });
})();
</script>