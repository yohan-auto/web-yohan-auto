<?php

namespace App\Filament\Resources\Customers\Pages;

use App\Filament\Resources\Customers\CustomerResource;
use App\Models\Customer;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditCustomer extends EditRecord
{
    protected static string $resource = CustomerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function (DeleteAction $action, Customer $record) {
                    if ($record->bookings()->exists()) {
                        Notification::make()
                            ->title('Customer tidak dapat dihapus')
                            ->body('Customer ini masih memiliki riwayat Booking. Hapus atau pertahankan data Booking sesuai kebutuhan terlebih dahulu.')
                            ->danger()
                            ->send();

                        $action->halt();
                    }
                }),
        ];
    }
}
