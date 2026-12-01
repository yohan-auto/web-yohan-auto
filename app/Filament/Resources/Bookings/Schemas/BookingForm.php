<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BookingForm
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
                    ->label('Mobil yang Dipesan')
                    ->relationship('mobil', 'nama_mobil')
                    ->searchable()
                    ->preload()
                    ->required(),

                DatePicker::make('tanggal_pemesanan')
                    ->label('Tanggal Pemesanan')
                    ->required()
                    ->native(false),

                Select::make('status')
                    ->label('Status Booking')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'disetujui' => 'Disetujui',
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
