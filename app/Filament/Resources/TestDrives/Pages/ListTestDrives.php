<?php

namespace App\Filament\Resources\TestDrives\Pages;

use App\Filament\Resources\TestDrives\TestDriveResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTestDrives extends ListRecords
{
    protected static string $resource = TestDriveResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
