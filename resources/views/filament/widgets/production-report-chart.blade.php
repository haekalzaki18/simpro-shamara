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