<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages;
use App\Models\Order;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms;
use Filament\Schemas\Schema; 

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-shopping-cart';
    }

    public static function getNavigationLabel(): string
    {
        return 'Pesanan / Orders';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Market';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('nama_pemesan')->required(),
                Forms\Components\TextInput::make('nomer_hp')
                    ->label('Nomor HP / WhatsApp')
                    ->tel() 
                    ->maxLength(20),
                Forms\Components\TextInput::make('nomor_pesanan')
                    ->default('ORD-' . date('Ymd') . '-' . rand(100, 999))
                    ->required()
                    ->unique(ignoreRecord: true),
                Forms\Components\DatePicker::make('tanggal_acara')->required(),
                Forms\Components\TextInput::make('tempat_acara')->required(),
                Forms\Components\TimePicker::make('jam_berangkat'),
                Forms\Components\TimePicker::make('jam_acara'),

                Forms\Components\Repeater::make('items')
                    ->relationship('items')
                    ->schema([
                        Forms\Components\Select::make('menu')
                            ->label('Pilih Menu')
                            ->options(\App\Models\Product::pluck('name', 'name')) 
                            ->required()
                            ->searchable(),

                        Forms\Components\TextInput::make('jumlah_porsi')
                            ->label('Jumlah (Porsi)')
                            ->numeric()
                            ->required()
                            ->minValue(1),

                        Forms\Components\Textarea::make('detail_menu')
                            ->label('Catatan Tambahan / Detail Menu')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(2)
                    ->addActionLabel('+ Tambah Menu Lain')
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_pesanan')->searchable(),
                Tables\Columns\TextColumn::make('nama_pemesan')->searchable(),
                Tables\Columns\TextColumn::make('tanggal_acara')->date()->sortable(),
                
                // TOMBOL EDIT (VERSI TEKS AMAN)
                Tables\Columns\TextColumn::make('edit_data')
                    ->label('Edit')
                    ->default('📝 Edit')
                    ->url(fn (Order $record) => Pages\EditOrder::getUrl(['record' => $record])),

                // TOMBOL PRINT (YANG SUDAH SUKSES)
                Tables\Columns\TextColumn::make('cetak_dokumen')
                    ->label('Cetak')
                    ->default('🖨️ Print') 
                    ->badge() 
                    ->color('success') 
                    ->url(fn (Order $record) => route('order.print', $record)) 
                    ->openUrlInNewTab(), 

                // TOMBOL KIRIM DAPUR (VERSI TEKS AMAN)
                // Kita kembali menggunakan link web.php sementara agar tidak error
                Tables\Columns\TextColumn::make('proses_dapur')
                    ->label('Proses')
                    ->default('🔥 Kirim Dapur')
                    ->badge()
                    ->color('warning')
                    ->url(fn (Order $record) => route('order.kirim_dapur', $record)),
            ])
            ->actions([]); // KOSONGKAN ACTIONS AGAR TIDAK ERROR
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}