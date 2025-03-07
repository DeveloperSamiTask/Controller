<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = ['code', 'user_id', 'module_id', 'kiosk_id', 'date', 'status'];

    protected $casts = [
        'date' => 'date',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function kiosk()
    {
        return $this->belongsTo(Kiosk::class);
    }

    public function details()
    {
        return $this->hasMany(OrderDetails::class);
    }

    public static function show($startDate, $endDate)
    {
        $role = auth()->user()->rol;

        // Definir filtros por rol
        $statusFilters = [
            'Administrador' => null,  // Puede ver todo
            'Supervisor'    => null,  // Puede ver todo
            'Controller'    => null,  // No está definido qué ve, así que lo dejamos igual
            'Almacen'       => ['!=', 0]  // Solo ve Pendientes,  Atendidos y cancelados
        ];

        // Base query
        $query = self::whereBetween('created_at', [$startDate, $endDate]);

        // Aplicar filtro de estado si corresponde
        if (isset($statusFilters[$role]) && is_array($statusFilters[$role])) {
            [$operator, $value] = $statusFilters[$role];
            $query->where('status', $operator ,$value);
        }

        // Obtener y formatear los datos
        return $query->get()->map(fn($row) => [
            'id'        => $row->id,
            'code'      => $row->code,
            'module'    => optional($row->module)->name,
            'module_id' => $row->module_id,
            'kiosk'     => optional($row->kiosk)->name,
            'kiosk_id'  => $row->kiosk_id,
            'date'      => $row->created_at->format('d-M-Y'),
            'status'    => $row->status,
        ]);
    }

    
}
