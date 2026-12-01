<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Models\Booking;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer.nama_pelanggan')
                    ->label('Nama Pelanggan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('mobil.nama_mobil')
                    ->label('Mobil')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('processedBy.name')
                    ->label('Diproses Oleh')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('tanggal_pemesanan')
                    ->label('Tanggal Pemesanan')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status Booking')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'menunggu' => 'warning',
                        'disetujui' => 'success',
                        'ditolak' => 'danger',
                        'dibatalkan' => 'gray',
                        'selesai' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('tanggal_diproses')
                    ->label('Tanggal Diproses')
                    ->dateTime('d M Y H:i')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Konfirmasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Setujui Booking?')
                    ->modalDescription('Apakah kamu yakin ingin menyetujui booking ini?')
                    ->visible(fn (Booking $record): bool => $record->status === 'menunggu')
                    ->action(function (Booking $record): void {
                        $record->update([
                            'status' => 'disetujui',
                            'processed_by' => Auth::id(),
                            'tanggal_diproses' => now(),
                        ]);

                        Notification::make()
                            ->title('Booking berhasil disetujui')
                            ->success()
                            ->send();
                    }),

                Action::make('reject')
                    ->label('Batal')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Tolak Booking?')
                    ->modalDescription('Apakah kamu yakin ingin menolak booking ini?')
                    ->visible(fn (Booking $record): bool => $record->status === 'menunggu')
                    ->action(function (Booking $record): void {
                        $record->update([
                            'status' => 'ditolak',
                            'processed_by' => Auth::id(),
                            'tanggal_diproses' => now(),
                        ]);

                        Notification::make()
                            ->title('Booking berhasil ditolak')
                            ->success()
                            ->send();
                    }),

                EditAction::make()
                    ->label('Edit'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
