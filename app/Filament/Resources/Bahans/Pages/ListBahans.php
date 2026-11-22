<?php

namespace App\Filament\Resources\Bahans\Pages;

use App\Filament\Resources\Bahans\BahanResource;
use App\Services\CsvImport;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListBahans extends ListRecords
{
    protected static string $resource = BahanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('importBahan')
                ->label('Impor CSV Bahan')
                ->color('success')
                ->icon('heroicon-o-arrow-up-tray')
                ->form([
                    FileUpload::make('file')
                        ->label('Pilih bahan.csv')
                        ->disk('public')
                        ->directory('csv-imports')
                        ->required(),
                ])
                ->action(function (array $data) {
                    $result = app(CsvImport::class)
                        ->importBahan($data['file']);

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
