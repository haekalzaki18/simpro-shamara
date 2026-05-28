<?php
namespace App\Filament\Resources\Productions\Tables;

use App\Models\Order;
use App\Models\Production;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class ProductionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->dateTime('d M Y - H:i')
                    ->label('Tanggal Produksi')
                    ->sortable(),

                TextColumn::make('order.nomor_pesanan')
                    ->label('No. Pesanan')
                    ->default('-')
                    ->searchable(),

                TextColumn::make('product.name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'dalam_proses' => 'warning',
                        'selesai'      => 'success',
                        default        => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'dalam_proses' => 'Dalam Proses',
                        'selesai'      => 'Selesai',
                        default        => $state,
                    }),
            ])
            ->actions([
                Action::make('dalam_proses')
                    ->label('Dalam Proses')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->visible(fn (Production $record): bool => $record->status !== 'dalam_proses')
                    ->requiresConfirmation()
                    ->modalHeading('Ubah Status ke Dalam Proses?')
                    ->modalDescription('Produksi ini akan ditandai sedang berjalan.')
                    ->action(function (Production $record) {
                        $record->update(['status' => 'dalam_proses']);
                        Notification::make()
                            ->title('Status diubah ke Dalam Proses')
                            ->warning()
                            ->send();
                    }),

                Action::make('selesai')
                    ->label('Selesai')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Production $record): bool => $record->status !== 'selesai')
                    ->requiresConfirmation()
                    ->modalHeading('Tandai Produksi Selesai?')
                    ->modalDescription('Produksi ini akan ditandai selesai. Pesanan terkait juga akan diubah ke Done.')
                    ->action(function (Production $record) {
                        $record->update(['status' => 'selesai']);

                        // Sinkronisasi via order_id langsung
                        if ($record->order_id && $record->order) {
                            $record->order->update(['status' => 'done']);
                        }

                        // Sinkronisasi tambahan: semua order on_going
                        // yang tidak punya produksi aktif -> done
                        Order::where('status', 'on_going')
                            ->whereDoesntHave('productions', function ($q) {
                                $q->where('status', 'dalam_proses');
                            })
                            ->update(['status' => 'done']);

                        Notification::make()
                            ->title('Produksi selesai! Pesanan terkait diubah ke Done.')
                            ->success()
                            ->send();
                    }),
            ]);
    }
}
