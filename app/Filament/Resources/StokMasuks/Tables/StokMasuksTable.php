<?php

namespace App\Filament\Resources\StokMasuks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class StokMasuksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_stok_masuk')
                    ->label('ID Stok Masuk')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Dicatat Oleh')
                    ->searchable(),
                TextColumn::make('detail_stok_masuks.bahan.nama_bahan')
                    ->label('Bahan Baku')                    
                    ->searchable(),
                TextColumn::make('detail_stok_masuks.jumlah')
                    ->label('Jumlah masuk')
                    ->searchable(),
                TextColumn::make('tanggal')
                    ->label('Tanggal Masuk')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('catatan')
                    ->label('Catatan')
                    ->limit(40),
            ])
            ->defaultSort('tanggal', 'desc');
    }
}
