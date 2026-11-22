<?php

namespace App\Filament\Resources\StokMasuks\Pages;

use App\Filament\Resources\StokMasuks\StokMasukResource;
use Filament\Resources\Pages\CreateRecord;


class CreateStokMasuk extends CreateRecord
{
    protected static string $resource = StokMasukResource::class;
    
    protected function mutateFormDataBeforeCreate(array $data): array
{
    $data['id_user'] = \Filament\Facades\Filament::auth()->id();

    return $data;
}
}
