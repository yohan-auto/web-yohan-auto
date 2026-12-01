<?php

namespace App\Filament\Resources\TestDrives\Tables;

use App\Models\TestDrive;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class TestDrivesTable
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
                    ->placeholder('Belum diproses'),

                TextColumn::make('tanggal_test_drive')
                    ->label('Tanggal Test Drive')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('jam_test_drive')
                    ->label('Jam')
                    ->time('H:i')
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'menunggu' => 'warning',
                        'dikonfirmasi' => 'success',
                        'ditolak' => 'danger',
                        'dibatalkan' => 'gray',
                        'selesai' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('konfirmasi')
                    ->label('Konfirmasi')
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Test Drive')
                    ->modalDescription('Apakah kamu yakin ingin mengonfirmasi jadwal test drive ini?')
                    ->visible(fn (TestDrive $record): bool => $record->status === 'menunggu')
                    ->action(function (TestDrive $record): void {
                        $record->update([
                            'status' => 'dikonfirmasi',
                            'processed_by' => Auth::id(),
                        ]);

                        Notification::make()
                            ->title('Test Drive berhasil dikonfirmasi')
                            ->success()
                            ->send();
                    }),

                Action::make('batal')
                    ->label('Batal')
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->requiresConfirmation()
                    ->modalHeading('Batalkan Test Drive')
                    ->modalDescription('Apakah kamu yakin ingin membatalkan pengajuan ini?')
                    ->visible(fn (TestDrive $record): bool => $record->status === 'menunggu')
                    ->action(function (TestDrive $record): void {
                        $record->update([
                            'status' => 'dibatalkan',
                            'processed_by' => Auth::id(),
                        ]);

                        Notification::make()
                            ->title('Test Drive berhasil dibatalkan')
                            ->success()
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
