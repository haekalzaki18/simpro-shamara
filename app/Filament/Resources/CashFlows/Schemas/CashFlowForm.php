<?php

namespace App\Filament\Resources\CashFlows\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CashFlowForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('tanggal')
                    ->required(),
                Select::make('jenis')
                    ->options(['Pemasukan' => 'Pemasukan', 'Pengeluaran' => 'Pengeluaran'])
                    ->required(),
                TextInput::make('keterangan')
                    ->required(),
                TextInput::make('nominal')
                    ->required()
                    ->numeric(),
            ]);
    }
}
