<?php

namespace App\Filament\Resources\StokMasuks\Widgets;

use App\Models\Bahan;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class BahanMenipisWidget extends TableWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected static ?string $heading = 'Daftar Bahan Menipis';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Bahan::query()->whereColumn('stok', '<=', 'batas_minimum'))
            ->columns([
                TextColumn::make('kode')
                    ->label('Kode'),
                TextColumn::make('nama_bahan')
                    ->label('Nama Bahan')
                    ->searchable(),
                TextColumn::make('stok')
                    ->label('Stok Saat Ini')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('batas_minimum')
                    ->label('Batas Minimum')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('satuan_dasar')
                    ->label('Satuan')
                    ->badge(),
            ])
            ->defaultSort('nama_bahan')
            ->emptyStateHeading('Tidak ada bahan menipis')
            ->emptyStateDescription('Stok semua bahan masih di atas batas minimum.');
    }
}
