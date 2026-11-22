<?php

namespace App\Filament\Widgets;

use App\Models\Detail_pesanan;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class PenjualanPerMenuWidget extends TableWidget
{
    protected static ?bool $isLazyLoaded = false;

    protected static ?string $heading = 'Penjualan per Menu per Periode';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Detail_pesanan::query()
                    ->join('menus', 'menus.id_menu', '=', 'detail_pesanans.id_menu')
                    ->join('pesanans', 'pesanans.id_pesanan', '=', 'detail_pesanans.id_pesanan')
                    ->where('pesanans.status', '!=', 'dibatalkan')
                    ->selectRaw(
                        'menus.id_menu as detail_pesanan, menus.nama_menu, ' .
                        'SUM(detail_pesanans.jumlah) as jumlah_terjual, ' .
                        'SUM(detail_pesanans.subtotal) as total_penjualan'
                    )
                    ->groupBy('menus.id_menu', 'menus.nama_menu')
            )
            ->columns([
                TextColumn::make('nama_menu')
                    ->label('Menu')
                    ->searchable(),
                TextColumn::make('jumlah_terjual')
                    ->label('Jumlah Terjual')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('total_penjualan')
                    ->label('Total Penjualan')
                    ->formatStateUsing(fn ($state): string => 'Rp' . number_format((float) $state, 0, ',', '.'))
                    ->sortable(),
            ])
            ->filters([
                Filter::make('periode')
                    ->label('Rentang Tanggal')
                    ->schema([
                        DatePicker::make('dari')
                            ->label('Dari'),
                        DatePicker::make('sampai')
                            ->label('Sampai'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari'] ?? null,
                                fn (Builder $query, string $date): Builder => $query->whereDate('pesanans.created_at', '>=', $date)
                            )
                            ->when(
                                $data['sampai'] ?? null,
                                fn (Builder $query, string $date): Builder => $query->whereDate('pesanans.created_at', '<=', $date)
                            );
                    }),
            ])
            ->defaultSort('nama_menu');
    }
}
