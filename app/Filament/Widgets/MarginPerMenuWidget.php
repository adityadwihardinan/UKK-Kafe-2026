<?php

namespace App\Filament\Widgets;

use App\Models\Menu;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class MarginPerMenuWidget extends TableWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected static ?string $heading = 'Margin per Menu';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $hpp = 'SUM(reseps.takaran * bahans.harga_satuan)';

        return $table
            ->query(
                Menu::query()
                    ->leftJoin('reseps', 'reseps.id_menu', '=', 'menus.id_menu')
                    ->leftJoin('bahans', 'bahans.id_bahan', '=', 'reseps.id_bahan')
                    ->select([
                        'menus.id_menu',
                        'menus.nama_menu',
                        'menus.harga_jual',
                    ])
                    ->selectRaw("{$hpp} as hpp")
                    ->selectRaw("menus.harga_jual - {$hpp} as margin")
                    ->groupBy('menus.id_menu', 'menus.nama_menu', 'menus.harga_jual')
            )
            ->columns([
                TextColumn::make('nama_menu')
                    ->label('Menu')
                    ->searchable(),
                TextColumn::make('harga_jual')
                    ->label('Harga Jual')
                    ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('hpp')
                    ->label('HPP per Menu')
                    ->placeholder('Resep belum tersedia')
                    ->formatStateUsing(fn ($state): ?string => $state === null
                        ? null
                        : 'Rp' . number_format((float) $state, 0, ',', '.')),
                TextColumn::make('margin')
                    ->label('Margin per Menu')
                    ->placeholder('Resep belum tersedia')
                    ->formatStateUsing(fn ($state): ?string => $state === null
                        ? null
                        : 'Rp' . number_format((float) $state, 0, ',', '.'))
                    ->color(fn ($state): string => (float) $state < 0 ? 'danger' : 'success'),
            ])
            ->defaultSort('margin', 'desc');
    }
}
