<?php

namespace App\Filament\Resources\Menus\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_menu')
                    ->required(),
                TextInput::make('harga_jual')
                        ->required()
                        ->numeric()
                        ->mask(\Filament\Support\RawJs::make(
                            '$input.replace(/\B(?=(\d{3})+(?!\d))/g, ".")'
                        )),
                Select::make('status_menu')
                    ->options(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif', 'habis' => 'Habis'])
                    ->default('aktif')
                    ->required(),
            ]);
    }
}
