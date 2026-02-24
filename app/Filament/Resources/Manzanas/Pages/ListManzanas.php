<?php

namespace App\Filament\Resources\Manzanas\Pages;

use App\Filament\Resources\Manzanas\ManzanaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListManzanas extends ListRecords
{
    protected static string $resource = ManzanaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
