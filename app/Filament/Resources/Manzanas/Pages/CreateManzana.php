<?php

namespace App\Filament\Resources\Manzanas\Pages;

use App\Filament\Resources\Manzanas\ManzanaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateManzana extends CreateRecord
{
    protected static string $resource = ManzanaResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
