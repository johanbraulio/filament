<?php

namespace App\Filament\Resources\Manzanas\Pages;

use App\Filament\Resources\Manzanas\ManzanaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditManzana extends EditRecord
{
    protected static string $resource = ManzanaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
