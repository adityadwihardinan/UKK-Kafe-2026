<?php

namespace App\Filament\Resources\Reseps\Pages;

use App\Filament\Resources\Reseps\ResepResource;
use App\Services\CsvImport;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListReseps extends ListRecords
{
    protected static string $resource = ResepResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('importResep')
                ->label('Impor CSV Resep')
                ->color('warning')
                ->icon('heroicon-o-arrow-up-tray')
                ->form([
                    FileUpload::make('file')
                        ->label('Pilih resep.csv')
                        ->disk('public')
                        ->directory('csv-imports')
                        ->required(),
                ])
                ->action(function (array $data) {
                    $result = app(CsvImport::class)
                        ->importResep($data['file']);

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
