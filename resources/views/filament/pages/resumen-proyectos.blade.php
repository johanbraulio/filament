<x-filament-panels::page>
    <style>
        .resumen-container {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 1.25rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
        }
        .dark .stat-card {
            background: #1f2937;
            border-color: #374151;
        }
        .stat-icon {
            width: 3rem;
            height: 3rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
        }
        .stat-value {
            font-size: 1.5rem;
            font-weight: 800;
            color: #111827;
        }
        .dark .stat-value { color: white; }
        .stat-label {
            font-size: 0.75rem;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* PREMIUM FILTER STYLING */
        .filter-wrapper {
            background: white;
            border-radius: 1.5rem;
            padding: 0.5rem;
            border: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.03);
            max-width: fit-content;
            margin-bottom: 2.5rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .dark .filter-wrapper { background: #1f2937; border-color: #374151; }
        .filter-wrapper:hover { border-color: #3b82f6; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05); }
        
        .filter-icon-box {
            background: #f9fafb;
            color: #3b82f6;
            padding: 0.75rem;
            border-radius: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .dark .filter-icon-box { background: #111827; }
        
        .filter-content { padding-right: 1rem; }
        .filter-content label {
            display: block;
            font-size: 0.65rem;
            font-weight: 800;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: -0.25rem;
            margin-left: 0.5rem;
        }
        .filter-select-premium {
            border: none !important;
            background: transparent !important;
            font-size: 1rem !important;
            font-weight: 800 !important;
            color: #111827 !important;
            padding: 0.25rem 0.5rem !important;
            cursor: pointer;
            box-shadow: none !important;
            min-width: 240px;
        }
        .dark .filter-select-premium { color: white !important; }

        .project-section {
            margin-bottom: 4rem;
            animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .project-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid #f3f4f6;
        }
        .dark .project-header { border-color: #374151; }
        .project-title {
            font-size: 2.25rem;
            font-weight: 950;
            color: #111827;
            letter-spacing: -0.04em;
        }
        .dark .project-title { color: white; }

        .manzanas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 2.5rem;
        }
        .manzana-card {
            background: #ffffff;
            border-radius: 2rem;
            padding: 1.75rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.03);
            border: 1px solid #f3f4f6;
            transition: transform 0.3s;
        }
        .dark .manzana-card { background: #111827; border-color: #1f2937; }
        .manzana-title {
            font-size: 1.25rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            color: #111827;
        }
        .dark .manzana-title { color: #f9fafb; }
        .manzana-indicator {
            width: 0.5rem;
            height: 1.75rem;
            background: linear-gradient(180deg, #fbbf24 0%, #f59e0b 100%);
            border-radius: 1rem;
            margin-right: 1rem;
        }
        
        .lotes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 1.25rem;
        }

        /* LOTE CARD FIX - BLURRY ANIMATION RESOLVED BY REMOVING SCALE */
        .lote-card {
            border-radius: 1.25rem;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
            border: 2px solid transparent;
            
            /* Stability for transform */
            backface-visibility: hidden;
            transform: translateZ(0); 
            will-change: transform, box-shadow;
        }
        .lote-card:hover { 
            transform: translateY(-5px) translateZ(0); 
            z-index: 20; 
            cursor: pointer; 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: rgba(59, 130, 246, 0.4);
        }
        
        /* Estados */
        .lote-disponible { background: #f0fdf4; border-color: #dcfce7; }
        .dark .lote-disponible { background: rgba(22, 163, 74, 0.1); border-color: rgba(22, 163, 74, 0.2); }
        .lote-apartado { background: #fffbeb; border-color: #fef3c7; }
        .dark .lote-apartado { background: rgba(217, 119, 6, 0.1); border-color: rgba(217, 119, 6, 0.2); }
        .lote-vendido { background: #fef2f2; border-color: #fee2e2; }
        .dark .lote-vendido { background: rgba(220, 38, 38, 0.1); border-color: rgba(220, 38, 38, 0.2); }
        .lote-escriturado { background: #eff6ff; border-color: #dbeafe; }
        .dark .lote-escriturado { background: rgba(37, 99, 235, 0.1); border-color: rgba(37, 99, 235, 0.2); }

        .lote-name { font-weight: 950; font-size: 1rem; color: #111827; letter-spacing: -0.02em; }
        .dark .lote-name { color: #f3f4f6; }
        .lote-area { font-size: 0.75rem; color: #9ca3af; font-weight: 700; text-transform: uppercase; margin-top: 0.125rem; }
        .lote-price { font-size: 0.9375rem; font-weight: 900; color: #059669; margin: 0.5rem 0; }
        .dark .lote-price { color: #34d399; }

        .btn-vender {
            background: #111827;
            color: white;
            font-size: 0.65rem;
            font-weight: 900;
            padding: 0.5rem 0.75rem;
            border-radius: 0.75rem;
            margin-top: 0.75rem;
            border: none;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .btn-vender:hover { background: #374151; transform: translateY(-2px); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .dark .btn-vender { background: #3b82f6; }
        .dark .btn-vender:hover { background: #2563eb; }

        .btn-detalle {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            color: #4b5563;
            font-size: 0.65rem;
            font-weight: 800;
            padding: 0.45rem 0.5rem;
            border-radius: 0.75rem;
            margin-top: 0.375rem;
            border: 1px solid #e5e7eb;
            cursor: pointer;
            width: 100%;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.375rem;
        }
        .btn-detalle:hover { background: white; border-color: #3b82f6; color: #3b82f6; transform: translateY(-1px); }
        .dark .btn-detalle { background: rgba(31, 41, 55, 0.6); border-color: #374151; color: #9ca3af; }
        .dark .btn-detalle:hover { background: #1f2937; border-color: #3b82f6; color: #3b82f6; }

        .lote-badge {
            font-size: 0.65rem;
            font-weight: 900;
            padding: 0.3rem 0.6rem;
            border-radius: 0.6rem;
            text-transform: uppercase;
            margin-top: 0.75rem;
            letter-spacing: 0.025em;
        }
        .badge-disponible { background: #dcfce7; color: #166534; }
        .badge-apartado { background: #fef3c7; color: #92400e; }
        .badge-vendido { background: #fee2e2; color: #991b1b; }
        .badge-escriturado { background: #dbeafe; color: #1e40af; }

        .legend {
            display: flex;
            gap: 1.5rem;
            background: white;
            padding: 0.75rem 1.75rem;
            border-radius: 2rem;
            border: 1px solid #f3f4f6;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        }
        .dark .legend { background: #1f2937; border-color: #374151; }
        .legend-item { display: flex; align-items: center; gap: 0.625rem; font-size: 0.8125rem; font-weight: 700; color: #4b5563; }
        .dark .legend-item { color: #9ca3af; }
        .dot { width: 0.75rem; height: 0.75rem; border-radius: 50%; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05); }
    </style>

    <div class="resumen-container">
        {{-- Stats --}}
        <div class="stats-grid">
            @php
                $allLotes = $this->getProjects()->flatMap->manzanas->flatMap->lotes;
            @endphp
            <div class="stat-card">
                <div class="stat-icon" style="background: #eff6ff; color: #3b82f6;"><x-filament::icon icon="heroicon-o-squares-2x2" class="w-6 h-6" /></div>
                <div><div class="stat-label">Total Lotes</div><div class="stat-value">{{ $allLotes->count() }}</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #f0fdf4; color: #22c55e;"><x-filament::icon icon="heroicon-o-check-circle" class="w-6 h-6" /></div>
                <div><div class="stat-label">Disponibles</div><div class="stat-value">{{ $allLotes->where('lote_estado_id', \App\Models\LoteEstado::where('nombre', 'Disponible')->first()?->id)->count() }}</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #fffbeb; color: #f59e0b;"><x-filament::icon icon="heroicon-o-clock" class="w-6 h-6" /></div>
                <div><div class="stat-label">Apartados</div><div class="stat-value">{{ $allLotes->where('lote_estado_id', \App\Models\LoteEstado::where('nombre', 'Apartado')->first()?->id)->count() }}</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: #fef2f2; color: #ef4444;"><x-filament::icon icon="heroicon-o-shopping-bag" class="w-6 h-6" /></div>
                <div><div class="stat-label">Vendidos</div><div class="stat-value">{{ $allLotes->where('lote_estado_id', \App\Models\LoteEstado::where('nombre', 'Vendido')->first()?->id)->count() }}</div></div>
            </div>
        </div>

        {{-- Filters & Legend --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div class="filter-wrapper">
                <div class="filter-icon-box">
                    <x-filament::icon icon="heroicon-o-funnel" class="w-5 h-5" />
                </div>
                <div class="filter-content">
                    <label>Filtrar por Proyecto</label>
                    <select 
                        wire:model.live="proyecto_id"
                        class="filter-select-premium"
                    >
                        <option value="">Todos los Desarrollos</option>
                        @foreach(\App\Models\Proyecto::all() as $p)
                            <option value="{{ $p->id }}">{{ $p->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="legend">
                <div class="legend-item"><div class="dot" style="background: #22c55e;"></div>Disponible</div>
                <div class="legend-item"><div class="dot" style="background: #f59e0b;"></div>Apartado</div>
                <div class="legend-item"><div class="dot" style="background: #ef4444;"></div>Vendido</div>
                <div class="legend-item"><div class="dot" style="background: #3b82f6;"></div>Escriturado</div>
            </div>
        </div>

        {{-- Content --}}
        @foreach($this->getProjects() as $proyecto)
            <div class="project-section">
                <div class="project-header">
                    <h2 class="project-title">{{ $proyecto->nombre }}</h2>
                    <div style="font-weight: 800; color: #9ca3af; font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.05em;">
                        {{ $proyecto->manzanas->count() }} Manzanas en Desarrollo
                    </div>
                </div>

                <div class="manzanas-grid">
                    @foreach($proyecto->manzanas as $manzana)
                        <div class="manzana-card">
                            <div class="manzana-title">
                                <div class="manzana-indicator"></div>
                                {{ $manzana->nombre }}
                            </div>

                            <div class="lotes-grid">
                                @foreach($manzana->lotes as $lote)
                                    @php
                                        $estadoName = $lote->loteEstado?->nombre ?? 'Disponible';
                                        $class = 'lote-disponible';
                                        $badgeClass = 'badge-disponible';
                                        if($estadoName === 'Apartado') { $class = 'lote-apartado'; $badgeClass = 'badge-apartado'; }
                                        if($estadoName === 'Vendido') { $class = 'lote-vendido'; $badgeClass = 'badge-vendido'; }
                                        if($estadoName === 'Escriturado') { $class = 'lote-escriturado'; $badgeClass = 'badge-escriturado'; }
                                    @endphp
                                    <div class="lote-card {{ $class }}">
                                        <div class="lote-name">{{ $lote->nombre }}</div>
                                        <div class="lote-area">{{ number_format($lote->superficie, 0) }} m²</div>
                                        <div class="lote-price">$ {{ number_format($lote->precio, 0) }}</div>

                                        @if($estadoName === 'Disponible')
                                            <button 
                                                type="button"
                                                wire:click="mountAction('vender', { lote_id: {{ $lote->id }} })"
                                                class="btn-vender"
                                            >
                                                Vender Lote
                                            </button>
                                        @else
                                            <div class="lote-badge {{ $badgeClass }}">{{ $estadoName }}</div>
                                        @endif

                                        <button 
                                            type="button"
                                            wire:click="mountAction('detalle', { lote_id: {{ $lote->id }} })"
                                            class="btn-detalle"
                                        >
                                            <x-filament::icon icon="heroicon-o-chart-bar" class="w-3.5 h-3.5" />
                                            Historial
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <x-filament-actions::modals />
</x-filament-panels::page>
