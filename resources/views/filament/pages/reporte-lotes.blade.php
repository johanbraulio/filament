<x-filament-panels::page>
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Resumen detallado de estados y pagos por lote. Use los filtros de la tabla para refinar la búsqueda.
            </p>
        </div>
        
        {{ $this->table }}
    </div>
</x-filament-panels::page>
