<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nomor_pesanan')
                    ->required(),
                TextInput::make('nama_pemesan')
                    ->required(),
                DatePicker::make('tanggal_acara')
                    ->required(),
                TextInput::make('tempat_acara')
                    ->required(),
                TimePicker::make('jam_berangkat'),
                TimePicker::make('jam_acara'),
            ]);
    }
}
