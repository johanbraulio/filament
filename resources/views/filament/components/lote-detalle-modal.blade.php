<div style="font-family: 'Inter', system-ui, -apple-system, sans-serif; color: #1f2937;">
    <style>
        .lote-header-premium {
            background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
            border: 1px solid #e5e7eb;
            border-radius: 1.25rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }
        .text-hint-premium {
            font-size: 0.75rem;
            font-weight: 800;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 0.25rem;
        }
        .data-card-premium {
            background: white;
            border: 1px solid #f3f4f6;
            border-radius: 1rem;
            padding: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            transition: transform 0.2s;
        }
        .data-card-premium:hover { transform: translateY(-2px); }
        .payment-row-premium:hover { background: #f9fafb; }
    </style>

    {{-- Lote Summary Header --}}
    <div class="lote-header-premium">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <h2 style="font-size: 1.875rem; font-weight: 900; color: #111827; margin: 0; letter-spacing: -0.025em;">
                    {{ $lote->nombre }}
                </h2>
                <p style="font-size: 0.875rem; font-weight: 600; color: #6b7280; margin-top: 0.25rem;">
                    {{ $lote->manzana->proyecto->nombre }} <span style="color: #d1d5db; margin: 0 0.5rem;">•</span> {{ $lote->manzana->nombre }}
                </p>
            </div>
            @php $estadoColor = $lote->loteEstado?->color ?? 'gray'; @endphp
            <div style="background: white; padding: 0.5rem 1rem; border-radius: 2rem; border: 1px solid #e5e7eb; box-shadow: 0 1px 2px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 0.5rem;">
                <div style="width: 0.625rem; height: 0.625rem; border-radius: 50%; background: var(--{{ $estadoColor }}-500, #9ca3af);"></div>
                <span style="font-size: 0.8125rem; font-weight: 800; color: #374151; text-transform: uppercase;">{{ $lote->loteEstado?->nombre }}</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1.5rem;">
            <div class="data-card-premium">
                <div class="text-hint-premium">Precio Lista</div>
                <div style="font-size: 1.25rem; font-weight: 900; color: #111827;">$ {{ number_format($lote->precio, 2) }}</div>
            </div>
            <div class="data-card-premium">
                <div class="text-hint-premium">Superficie</div>
                <div style="font-size: 1.25rem; font-weight: 900; color: #111827;">{{ number_format($lote->superficie, 2) }} <span style="font-size: 0.875rem; font-weight: 500; color: #9ca3af;">m²</span></div>
            </div>
        </div>
    </div>

    @php
        $venta = $lote->ventas()->latest()->first();
    @endphp

    @if($venta)
        <div style="margin-top: 2.5rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                <div style="flex: 1; height: 1px; background: #e5e7eb;"></div>
                <h3 style="font-size: 0.75rem; font-weight: 800; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.15em;">Información Comercial</h3>
                <div style="flex: 1; height: 1px; background: #e5e7eb;"></div>
            </div>

            <div style="background: white; border: 1px solid #e5e7eb; border-radius: 1.25rem; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);">
                <div style="padding: 1.5rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; border-bottom: 1px solid #f3f4f6;">
                    <div>
                        <div class="text-hint-premium" style="color: #3b82f6;">Cliente Receptivo</div>
                        <div style="font-size: 1rem; font-weight: 800; color: #111827; text-transform: uppercase;">{{ $venta->cliente->nombre }} {{ $venta->cliente->apellido_paterno }}</div>
                    </div>
                    <div style="text-align: right;">
                        <div class="text-hint-premium">Asesor</div>
                        <div style="font-size: 1rem; font-weight: 700; color: #4b5563;">{{ $venta->user->name }}</div>
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); background: #fafafa; padding: 1.25rem;">
                    <div style="text-align: center;">
                        <div class="text-hint-premium">Total Pactado</div>
                        <div style="font-size: 1.125rem; font-weight: 900; color: #111827;">$ {{ number_format($venta->monto_total, 0) }}</div>
                    </div>
                    <div style="text-align: center; border-left: 1px solid #eee; border-right: 1px solid #eee;">
                        <div class="text-hint-premium">Total Pagado</div>
                        <div style="font-size: 1.125rem; font-weight: 900; color: #059669;">$ {{ number_format($venta->monto_pagado, 0) }}</div>
                    </div>
                    <div style="text-align: center;">
                        <div class="text-hint-premium">Saldo Restante</div>
                        <div style="font-size: 1.125rem; font-weight: 900; color: #dc2626;">$ {{ number_format($venta->monto_total - $venta->monto_pagado, 0) }}</div>
                    </div>
                </div>
            </div>

            @if($venta->pagos->count() > 0)
                <div style="margin-top: 2rem;">
                    <h4 style="font-size: 0.8125rem; font-weight: 800; color: #374151; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                        <x-filament::icon icon="heroicon-o-credit-card" class="w-4 h-4 text-gray-400" />
                        Historial de Pagos
                    </h4>
                    <div style="background: white; border: 1px solid #e5e7eb; border-radius: 1rem; overflow: hidden;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead style="background: #f9fafb;">
                                <tr>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-size: 0.65rem; font-weight: 800; color: #6b7280; text-transform: uppercase;">Fecha</th>
                                    <th style="padding: 0.75rem 1rem; text-align: right; font-size: 0.65rem; font-weight: 800; color: #6b7280; text-transform: uppercase;">Monto</th>
                                    <th style="padding: 0.75rem 1rem; text-align: left; font-size: 0.65rem; font-weight: 800; color: #6b7280; text-transform: uppercase;">Registro</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($venta->pagos->sortByDesc('fecha_pago') as $pago)
                                    <tr class="payment-row-premium" style="border-top: 1px solid #f3f4f6;">
                                        <td style="padding: 0.75rem 1rem; font-size: 0.875rem; font-weight: 600; color: #4b5563;">{{ $pago->fecha_pago->format('d/m/Y') }}</td>
                                        <td style="padding: 0.75rem 1rem; font-size: 0.875rem; font-weight: 800; color: #111827; text-align: right;">$ {{ number_format($pago->monto, 2) }}</td>
                                        <td style="padding: 0.75rem 1rem; font-size: 0.75rem; color: #9ca3af;">{{ $pago->user->name }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div style="margin-top: 1.5rem; padding: 2rem; border: 2px dashed #f3f4f6; border-radius: 1rem; text-align: center; color: #9ca3af; font-style: italic; font-size: 0.875rem;">
                    No se han registrado pagos para esta venta.
                </div>
            @endif
        </div>
    @else
        <div style="margin-top: 2rem; padding: 3rem; background: #f9fafb; border-radius: 1.5rem; text-align: center;">
            <div style="color: #d1d5db; margin-bottom: 1rem;"><x-filament::icon icon="heroicon-o-information-circle" class="w-12 h-12 mx-auto" /></div>
            <p style="font-size: 0.9375rem; font-weight: 600; color: #6b7280; margin: 0;">No existe una venta activa para este lote.</p>
            <p style="font-size: 0.8125rem; color: #9ca3af; margin-top: 0.25rem;">Regresa al resumen para iniciar un trámite comercial.</p>
        </div>
    @endif
</div>
