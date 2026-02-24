<?php

namespace App\Filament\Pages;

use App\Models\Lote;
use App\Models\Proyecto;
use App\Models\Venta;
use App\Filament\Resources\Ventas\Schemas\VentaForm;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Colors\Color;
use BackedEnum;

class ResumenProyectos extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-presentation-chart-line';

    protected string $view = 'filament.pages.resumen-proyectos';

    protected static ?string $title = 'Resumen de Proyectos';

    protected static ?string $navigationLabel = 'Resumen Interactivo';
    
    public ?int $proyecto_id = null;

    protected $queryString = [
        'proyecto_id' => ['except' => ''],
    ];

    public function getProjects()
    {
        $query = Proyecto::with(['manzanas.lotes.loteEstado']);
        
        if ($this->proyecto_id) {
            $query->where('id', $this->proyecto_id);
        }
        
        return $query->get();
    }

    public function venderAction(): Action
    {
        return Action::make('vender')
            ->label('Vender Lote')
            ->modalHeading(fn (array $arguments) => 'Vender '.Lote::find($arguments['lote_id'] ?? null)?->nombre)
            ->modalWidth('2xl')
            ->form(VentaForm::configure())
            ->fillForm(fn (array $arguments): array => [
                'lote_id' => $arguments['lote_id'] ?? null,
                'fecha_venta' => now(),
            ])
            ->action(function (array $data) {
                \Illuminate\Support\Facades\Log::info('SUBMIT CAPTURADO - DATOS:', $data);
                
                // Forzamos el user_id ya que no está en el form
                $data['user_id'] = auth()->id();
                
                try {
                    Venta::create($data);
                    
                    Notification::make()
                        ->title('Venta registrada con éxito')
                        ->success()
                        ->send();
                        
                    return redirect()->to(request()->header('Referer'));
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('ERROR EN GUARDADO: ' . $e->getMessage());
                    Notification::make()
                        ->title('Error al registrar venta')
                        ->body($e->getMessage())
                        ->danger()
                        ->persistent()
                        ->send();
                }
            });
    }

    public function detalleAction(): Action
    {
        return Action::make('detalle')
            ->label('Detalle de Pagos')
            ->modalHeading('Detalle de Pagos')
            ->modalContent(fn (array $arguments) => view('filament.components.lote-detalle-modal', [
                'lote' => Lote::find($arguments['lote_id']),
            ]))
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Cerrar');
    }
}
