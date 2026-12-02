<?php

namespace App\Filament\Resources\Penjualans\Schemas;

use App\Models\Booking;
use App\Models\Mobil;
use App\Models\Penjualan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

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
                    ->relationship(
                        name: 'mobil',
                        titleAttribute: 'nama_mobil',
                        modifyQueryUsing: function (
                            Builder $query,
                            ?Penjualan $record
                        ) {
                            $query
                                ->where(function (Builder $query) use ($record) {
                                    $query->whereDoesntHave('penjualans');

                                    if ($record) {
                                        $query->orWhereKey($record->mobil_id);
                                    }
                                })
                                ->with('brand');
                        }
                    )
                    ->getOptionLabelFromRecordUsing(
                        fn (Mobil $record): string =>
                            ($record->brand?->nama_merek ?? 'Tanpa Merek')
                            . ' - ' . $record->nama_mobil
                            . ' - Rp' . number_format(
                                (float) $record->harga,
                                0,
                                ',',
                                '.'
                            )
                    )
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set) {
                        $mobil = Mobil::find($state);

                        $set('total_harga', $mobil?->harga);
                    })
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
                    ->readOnly()
                    ->required(),

                Select::make('metode_pembayaran')
                    ->label('Metode Pembayaran')
                    ->options([
                        'tunai' => 'Tunai',
                        'cicilan' => 'Kredit',
                    ])
                    ->required(),

                Select::make('status')
                    ->label('Status Penjualan')
                    ->options([
                        'menunggu' => 'Belum Lunas',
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
