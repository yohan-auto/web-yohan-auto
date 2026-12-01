<?php

namespace App\Filament\Resources\Penjualans\Schemas;

use App\Models\Booking;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PenjualanForm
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
                    ->label('Mobil Terjual')
                    ->relationship('mobil', 'nama_mobil')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('booking_id')
                    ->label('Booking Terkait')
                    ->relationship('booking', 'id')
                    ->getOptionLabelFromRecordUsing(
                        fn (Booking $record): string => 'Booking #' . $record->id
                    )
                    ->searchable()
                    ->preload(),

                DatePicker::make('tanggal_penjualan')
                    ->label('Tanggal Penjualan')
                    ->default(now())
                    ->required()
                    ->native(false),

                TextInput::make('total_harga')
                    ->label('Total Harga')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                Select::make('metode_pembayaran')
                    ->label('Metode Pembayaran')
                    ->options([
                        'tunai' => 'Tunai',
                        'cicilan' => 'Cicilan',
                    ])
                    ->required(),

                Select::make('status')
                    ->label('Status Penjualan')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'lunas' => 'Lunas',
                        'dibatalkan' => 'Dibatalkan',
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
