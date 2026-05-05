<?php

namespace App\Filament\Resources\CashFlows;

use App\Filament\Resources\CashFlows\Pages;
use App\Models\CashFlow;
use Filament\Forms;
use Filament\Schemas\Schema; // Penawar error form
use Filament\Resources\Resource;
use Filament\Tables;

class CashFlowResource extends Resource
{
    protected static ?string $model = CashFlow::class;

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-banknotes';
    }

    public static function getNavigationLabel(): string
    {
        return 'Laporan Keuangan';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Keuangan';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\DatePicker::make('tanggal')
                    ->label('Tanggal Transaksi')
                    ->default(now())
                    ->required(),

                Forms\Components\Select::make('jenis')
                    ->label('Jenis Arus Kas')
                    ->options([
                        'Pemasukan' => 'Pemasukan (Uang Masuk)',
                        'Pengeluaran' => 'Pengeluaran (Uang Keluar)',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('keterangan')
                    ->label('Keterangan (Contoh: Bayar Listrik / DP Roti)')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('nominal')
                    ->label('Nominal (Rp)')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('jenis')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pemasukan' => 'success', // Warna Hijau
                        'Pengeluaran' => 'danger', // Warna Merah
                        default => 'warning',
                    }),

                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->searchable(),

                // Format Rupiah (Rp) manual yang 100% aman
                Tables\Columns\TextColumn::make('nominal')
                    ->label('Nominal')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),

                // TOMBOL EDIT (VERSI TEKS AMAN ANTI-ERROR)
                Tables\Columns\TextColumn::make('edit_data')
                    ->label('Aksi')
                    ->default('📝 Edit')
                    ->color('primary')
                    ->url(fn (CashFlow $record) => Pages\EditCashFlow::getUrl(['record' => $record])),
            ])
            ->defaultSort('tanggal', 'desc')
            ->filters([
                //
            ])
            ->actions([]) // KOSONGKAN AGAR TIDAK ERROR
            ->bulkActions([]); // KOSONGKAN AGAR TIDAK ERROR
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCashFlows::route('/'),
            'create' => Pages\CreateCashFlow::route('/create'),
            'edit' => Pages\EditCashFlow::route('/{record}/edit'),
        ];
    }
}