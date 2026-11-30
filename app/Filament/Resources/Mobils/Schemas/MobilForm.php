<?php

namespace App\Filament\Resources\Mobils\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MobilForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('brand_id')
                    ->label('Merek Mobil')
                    ->relationship(
                        name: 'brand',
                        titleAttribute: 'nama_merek'
                    )
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('nama_mobil')
                    ->required(),

                Select::make('tahun')
                    ->label('Tahun Kendaraan')
                    ->options(
                        collect(range(date('Y'), 1970))
                            ->mapWithKeys(fn ($year) => [$year => $year])
                            ->all()
                    )
                    ->searchable()
                    ->required(),

                TextInput::make('harga')
                    ->label('Harga Kendaraan')
                    ->numeric()
                    ->prefix('Rp')
                    ->placeholder('Contoh: 150000000')
                    ->required(),

                Select::make('transmisi')
                    ->label('Transmisi')
                    ->options([
                        'Manual' => 'Manual',
                        'Matic' => 'Matic',
                    ])
                    ->required(),

                Select::make('jenis_bahan_bakar')
                    ->label('Jenis Bahan Bakar')
                    ->options([
                        'Bensin' => 'Bensin',
                        'Diesel' => 'Diesel',
                        'Hybrid' => 'Hybrid',
                        'Listrik' => 'Listrik',
                    ])
                    ->required(),

                TextInput::make('kilometer')
                    ->numeric(),

                TextInput::make('warna'),

                Textarea::make('deskripsi')
                    ->columnSpanFull(),

                Select::make('status')
                    ->label('Status Mobil')
                    ->options([
                        'tersedia' => 'Tersedia',
                        'dipesan' => 'Dipesan',
                        'terjual' => 'Terjual',
                    ])
                    ->default('tersedia')
                    ->required(),

                Repeater::make('images')
                    ->label('Foto Mobil')
                    ->relationship()
                    ->schema([
                        FileUpload::make('foto')
                            ->label('Upload Foto')
                            ->image()
                            ->disk('public')
                            ->directory('mobils')
                            ->required(),

                        Toggle::make('foto_utama')
                            ->label('Jadikan Foto Utama')
                            ->default(false),
                    ])
                    ->maxItems(6)
                    ->addActionLabel('Tambah Foto')
                    ->columnSpanFull(),
            ]);
    }
}
