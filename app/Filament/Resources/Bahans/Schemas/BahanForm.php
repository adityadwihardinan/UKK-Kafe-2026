<?php

namespace App\Filament\Resources\Bahans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BahanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('kode')
                    ->label('Kode Bahan (API)')
                    ->required()
                    ->maxLength(100)
                    ->unique(ignoreRecord: true),
                TextInput::make('nama_bahan')
                    ->required(),
                TextInput::make('stok')
                    ->required()
                    ->numeric(),
                TextInput::make('batas_minimum')
                    ->required()
                    ->numeric(),
                Select::make('satuan_dasar')
                    ->options(['gram' => 'Gram', 'ml' => 'Ml', 'pcs' => 'Pcs'])
                    ->required(),
                TextInput::make('harga_satuan')
                    ->required()
                    ->numeric(),
            ]);
    }
}
