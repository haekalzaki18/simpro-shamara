<?php

// 1. KTP WAJIB: Sesuai dengan folder Anda yang bernama 'Orders'
namespace App\Filament\Resources\Orders;

// 2. KTP PAGES WAJIB: Mengarahkan ke folder 'Pages' yang posisinya bersebelahan
use App\Filament\Resources\Orders\Pages;
use App\Models\Order;
use App\Models\Production; 
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;

// Sesuai dengan tuntutan sistem Anda sebelumnya
use Filament\Schemas\Schema;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;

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
                TextInput::make('nama_pemesan')->required(),
                TextInput::make('nomor_pesanan')
                    ->default('ORD-' . date('Ymd') . '-' . rand(100, 999))
                    ->required()
                    ->unique(ignoreRecord: true),
                DatePicker::make('tanggal_acara')->required(),
                TextInput::make('tempat_acara')->required(),
                TimePicker::make('jam_berangkat'),
                TimePicker::make('jam_acara'),

                Repeater::make('items')
                    ->relationship('items')
                    ->schema([
                        TextInput::make('menu')->required(),
                        TextInput::make('jumlah_porsi')->label('Jumlah (Porsi)')->numeric()->required(),
                        Textarea::make('detail_menu')->label('Detail Menu')->rows(3),
                    ])->columns(2)
                    ->addActionLabel('Tambah Menu Lain')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_pesanan')->searchable(),
                Tables\Columns\TextColumn::make('nama_pemesan')->searchable(),
                Tables\Columns\TextColumn::make('tanggal_acara')->date()->sortable(),
                Tables\Columns\TextColumn::make('cetak_dokumen')
                    ->label('Cetak')
                    ->default('🖨️ Print') // Teks yang akan muncul
                    ->badge() // Membuat teksnya memiliki kotak background seperti tombol
                    ->color('success') // Memberikan warna hijau
                    ->url(fn (Order $record) => route('order.print', $record)) // Arahkan ke rute kertas print
                    ->openUrlInNewTab(), // Buka di tab baru
                 Tables\Columns\TextColumn::make('kirim_dapur')
                    ->label('Proses')
                    ->default('🔥 Kirim Dapur')
                    ->badge()
                    ->color('warning') // Warna oranye
                    ->url(fn (Order $record) => route('order.kirim_dapur', $record)),
            ])
            ->actions([
            
            ]);
    }

    public static function getPages(): array
    {
        return [
            // Memanggil ListOrders, CreateOrder, EditOrder dari folder Pages
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}