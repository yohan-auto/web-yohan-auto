<?php

namespace App\Filament\Resources\Penjualans\Pages;

use App\Filament\Resources\Penjualans\PenjualanResource;
use App\Models\Mobil;
use App\Models\Penjualan;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPenjualan extends EditRecord
{
    protected static string $resource = PenjualanResource::class;

    protected ?int $oldMobilId = null;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function (Penjualan $record) {
                    $record->mobil()->update([
                        'status' => 'tersedia',
                    ]);
                }),
        ];
    }

    protected function beforeSave(): void
    {
        $this->oldMobilId = $this->record->mobil_id;
    }

    protected function afterSave(): void
    {
        if (
            $this->oldMobilId !== null &&
            $this->oldMobilId !== $this->record->mobil_id
        ) {
            Mobil::whereKey($this->oldMobilId)
                ->whereDoesntHave('penjualans', function ($query) {
                    $query->where('status', 'lunas');
                })
                ->update(['status' => 'tersedia']);
        }

        $this->record->mobil()->update([
            'status' => $this->record->status === 'lunas'
                ? 'terjual'
                : 'tersedia',
        ]);
    }
}
