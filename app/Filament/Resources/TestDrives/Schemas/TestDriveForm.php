<?php

namespace App\Filament\Resources\TestDrives\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class TestDriveForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('customer_id')
                    ->label('Nama Pelanggan')
                    ->relationship('customer', 'nama_pelanggan')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('mobil_id')
                    ->label('Mobil yang Dites')
                    ->relationship('mobil', 'nama_mobil')
                    ->searchable()
                    ->preload()
                    ->required(),

                DatePicker::make('tanggal_test_drive')
                    ->label('Tanggal Test Drive')
                    ->required()
                    ->native(false),

                TimePicker::make('jam_test_drive')
                    ->label('Jam Test Drive')
                    ->required(),

                Select::make('status')
                    ->label('Status Test Drive')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'dikonfirmasi' => 'Dikonfirmasi',
                        'ditolak' => 'Ditolak',
                        'dibatalkan' => 'Dibatalkan',
                        'selesai' => 'Selesai',
                    ])
                    ->default('menunggu')
                    ->required(),

                Textarea::make('catatan')
                    ->label('Catatan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
