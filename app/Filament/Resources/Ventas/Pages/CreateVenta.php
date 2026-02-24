<?php

namespace App\Filament\Resources\Ventas\Pages;

use App\Filament\Resources\Ventas\VentaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVenta extends CreateRecord
{
    protected static string $resource = VentaResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        if (request()->has('lote_id')) {
            $data['lote_id'] = request()->query('lote_id');
            
            // También cargamos el monto total automáticamente
            $lote = \App\Models\Lote::find($data['lote_id']);
            if ($lote) {
                $data['monto_total'] = $lote->precio;
            }
        }

        return $data;
    }
}
