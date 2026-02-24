<?php

namespace App\Observers;

use App\Models\Venta;

class VentaObserver
{
    /**
     * Handle the Venta "created" event.
     */
    public function created(Venta $venta): void
    {
        $estadoApartado = \App\Models\LoteEstado::where('nombre', 'Apartado')->first();
        $lote = $venta->lote;
        $lote->lote_estado_id = $estadoApartado->id;
        $lote->save();
    }

    /**
     * Handle the Venta "deleted" event.
     */
    public function deleted(Venta $venta): void
    {
        $estadoDisponible = \App\Models\LoteEstado::where('nombre', 'Disponible')->first();
        $lote = $venta->lote;
        $lote->lote_estado_id = $estadoDisponible->id;
        $lote->save();
    }

    /**
     * Handle the Venta "restored" event.
     */
    public function restored(Venta $venta): void
    {
        //
    }

    /**
     * Handle the Venta "force deleted" event.
     */
    public function forceDeleted(Venta $venta): void
    {
        //
    }
}
