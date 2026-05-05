<?php

namespace App\Filament\Resources\CashFlows\Pages;

use App\Filament\Resources\CashFlows\CashFlowResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCashFlows extends ListRecords
{
    protected static string $resource = CashFlowResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    // --- KODE INI YANG MEMANGGIL 3 KOTAK AJAIB KE ATAS TABEL ---
    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Resources\CashFlows\Widgets\CashFlowStats::class,
        ];
    }
}