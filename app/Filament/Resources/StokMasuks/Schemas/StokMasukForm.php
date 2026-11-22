<?php

namespace App\Filament\Resources\StokMasuks\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class StokMasukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DateTimePicker::make('tanggal')
                    ->label('Tanggal Stok Masuk')
                    ->default(now())
                    ->required(),

                Repeater::make('detail_stok_masuks')
                    ->label('Daftar Bahan')
                    ->relationship()
                    ->schema([
                        Select::make('id_bahan')
                            ->label('Bahan Baku')
                            ->relationship('bahan', 'nama_bahan')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('jumlah')
                            ->label('Jumlah')
                            ->numeric()
                            ->minValue(1)
                            ->required(),
                    ])
                    ->minItems(1)
                    ->required(),

                Textarea::make('catatan')
                    ->label('Catatan')
                    ->nullable(),
            ]);
    }
}