<?php

namespace App\Filament\Resources\Mobils\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MobilsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto Mobil')
                    ->getStateUsing(function ($record) {
                        $fotoUtama = $record->images
                            ->first(fn ($image) => (bool) $image->foto_utama);

                        return $fotoUtama?->foto
                            ?? $record->images->first()?->foto;
                    })
                    ->disk('public')
                    ->height(50)
                    ->width(70),

                TextColumn::make('brand.nama_merek')
                    ->label('Merek Mobil')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nama_mobil')
                    ->searchable(),

                TextColumn::make('tahun'),

                TextColumn::make('harga')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('transmisi')
                    ->searchable(),

                TextColumn::make('jenis_bahan_bakar')
                    ->searchable(),

                TextColumn::make('kilometer')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('warna')
                    ->searchable(),

                TextColumn::make('status')
                    ->badge(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
