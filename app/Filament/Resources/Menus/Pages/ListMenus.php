<?php

namespace App\Filament\Resources\Menus\Pages;

use App\Filament\Resources\Menus\MenuResource;
use App\Services\CsvImport;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListMenus extends ListRecords
{
    protected static string $resource = MenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('importMenu')
                ->label('Impor CSV Menu')
                ->color('info')
                ->icon('heroicon-o-arrow-up-tray')
                ->form([
                    FileUpload::make('file')
                        ->label('Pilih menu.csv')
                        ->disk('public')
                        ->directory('csv-imports')
                        ->required(),
                ])
                ->action(function (array $data) {
                    $result = app(CsvImport::class)
                        ->importMenu($data['file']);

                    Notification::make()
                        ->title($result['message'])
                        ->success($result['success'])
                        ->danger(! $result['success'])
                        ->send();
                }),

            CreateAction::make(),
        ];
    }
}
