<?php

namespace App\Observers;

use App\Models\Pago;

class PagoObserver
{
    /**
     * Handle the Pago "created" event.
     */
    public function created(Pago $pago): void
    {
        $venta = $pago->venta;
        
        // La validación de excedente se hará en el Formulario/Request para mejor UX,
        // pero aquí reforzamos la integridad.
        $venta->monto_pagado += $pago->monto;
        
        if ($venta->monto_pagado >= $venta->monto_total) {
            $venta->estado = 'completado';
            
            $estadoVendido = \App\Models\LoteEstado::where('nombre', 'Vendido')->first();
            $lote = $venta->lote;
            $lote->lote_estado_id = $estadoVendido->id;
            $lote->save();
        }
        
        $venta->save();
    }

    /**
     * Handle the Pago "deleted" event.
     */
    public function deleted(Pago $pago): void
    {
        $venta = $pago->venta;
        $venta->monto_pagado -= $pago->monto;
        
        if ($venta->monto_pagado < $venta->monto_total) {
            $venta->estado = 'pendiente';
            
            $estadoApartado = \App\Models\LoteEstado::where('nombre', 'Apartado')->first();
            $lote = $venta->lote;
            $lote->lote_estado_id = $estadoApartado->id;
            $lote->save();
        }
        
        $venta->save();
    }

    /**
     * Handle the Pago "restored" event.
     */
    public function restored(Pago $pago): void
    {
        //
    }

    /**
     * Handle the Pago "force deleted" event.
     */
    public function forceDeleted(Pago $pago): void
    {
        //
    }
}
