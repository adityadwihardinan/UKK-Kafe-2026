<?php

namespace App\Filament\Resources\Reseps\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Grouping\Group;

class ResepsTable
{
    public static function configure(Table $table): Table
    {
        return $table
        ->defaultGroup(
            Group::make('menu.nama_menu')
                ->label('Menu')
                ->collapsible()
        )
            ->columns([
                TextColumn::make('bahan.nama_bahan')
                    ->label('Bahan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('takaran')
                    ->label('Takaran')
                    ->numeric()
                    ->sortable(),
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
