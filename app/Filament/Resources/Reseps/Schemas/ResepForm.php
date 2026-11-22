<?php

namespace App\Filament\Resources\Reseps\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ResepForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('id_menu')
                    ->relationship(
                        name: 'menu',
                        titleAttribute: 'nama_menu'
                    ),
                TextInput::make('id_bahan')
                    ->required()
                    ->numeric(),
                Select::make('id_bahan')
                    ->relationship(
                        name: 'bahan',
                        titleAttribute: 'nama_bahan'
                    ),
                TextInput::make('takaran')
                    ->required()
                    ->numeric(),
            ]);
    }
}
