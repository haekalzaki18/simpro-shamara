<?php
namespace App\Filament\Resources\Orders\Tables;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor_pesanan')->searchable(),
                TextColumn::make('nama_pemesan')->searchable(),
                TextColumn::make('tanggal_acara')->date()->sortable(),
                TextColumn::make('tempat_acara')->searchable(),
                TextColumn::make('jam_berangkat')->time()->sortable(),
                TextColumn::make('jam_acara')->time()->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending'  => 'gray',
                        'on_going' => 'warning',
                        'done'     => 'success',
                        default    => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending'  => 'Pending',
                        'on_going' => 'On Going',
                        'done'     => 'Done',
                        default    => $state,
                    }),
            ])
            ->recordActions([
                Action::make('kirim_dapur')
                    ->label('Kirim Dapur')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('warning')
                    ->visible(fn (Order $record): bool => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->modalHeading('Kirim Pesanan ke Dapur?')
                    ->modalDescription('Pesanan ini akan dikirim ke dapur dan statusnya berubah ke On Going.')
                    ->action(function (Order $record) {
                        $record->update(['status' => 'on_going']);
                        Notification::make()
                            ->title('Pesanan berhasil dikirim ke dapur!')
                            ->warning()
                            ->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}


