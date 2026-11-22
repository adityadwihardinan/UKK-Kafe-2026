<?php

namespace App\Filament\Pages;

use App\Models\Bahan;
use App\Services\SupplierApiService;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use RuntimeException;

class SupplierPrices extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrow-path';

    protected static ?string $navigationLabel = 'Harga Supplier';

    protected static ?string $title = 'Harga Supplier';

    protected string $view = 'filament.pages.supplier-prices';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('syncPrices')
                ->label('Sinkronkan Harga')
                ->icon('heroicon-o-arrow-path')
                ->action(function (): void {
                    try {
                        $updatedCount = app(SupplierApiService::class)->syncLatestPrices();
                    } catch (RuntimeException $exception) {
                        Notification::make()
                            ->title('Sinkronisasi gagal')
                            ->body($exception->getMessage())
                            ->danger()
                            ->send();

                        return;
                    }

                    Notification::make()
                        ->title('Sinkronisasi selesai')
                        ->body("Harga diperbarui untuk {$updatedCount} bahan.")
                        ->success()
                        ->send();
                }),
        ];
    }

    protected function getViewData(): array
    {
        return [
            'bahans' => Bahan::query()->orderBy('nama_bahan')->get(),
        ];
    }
}
