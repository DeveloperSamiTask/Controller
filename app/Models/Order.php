<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'code',
        'user_id',
        'module_id',
        'kiosk_id',
        'observation',
        'fulfillment_type',
        'required_date',
        'date',
        'status',
    ];

    protected $casts = [
        'date' => 'datetime',
        'required_date' => 'date',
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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function show($startDate, $endDate)
    {
        $role = auth()->user()->rol;
        $allowedKiosks = explode(',', auth()->user()->kiosks_allowed);

        // Filtros por rol
        $statusFilters = [
            'Administrador' => null,
            'Supervisor'    => null,
            'Controller'    => null,
            'Almacen'       => ['!=', 0],
        ];

        $query = self::whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('kiosk_id', $allowedKiosks)->orderBy('created_at', 'desc'); // 🔐 Solo kioskos permitidos

        if (isset($statusFilters[$role]) && is_array($statusFilters[$role])) {
            [$operator, $value] = $statusFilters[$role];
            $query->where('status', $operator, $value);
        }

        return $query->get()->map(fn($row) => [
            'id'        => $row->id,
            'code'      => $row->code,
            'user'      => optional($row->user)->name,
            'module'    => optional($row->module)->name,
            'module_id' => $row->module_id,
            'kiosk'     => optional($row->kiosk)->name,
            'kiosk_id'  => $row->kiosk_id,
            'observation'  => $row->observation,
            'fulfillment_type' => $row->fulfillment_type,
            'required_date' => $row->required_date?->format('Y-m-d'),
            'date' => $row->date?->locale('es')->translatedFormat('d M Y h:i A'),
            'issue_date' => $row->created_at->locale('es')->translatedFormat('d M Y h:i A'),
            'status'    => $row->status,
            'img' => $row->img_authorization ? asset('storage/orders/' . $row->img_authorization) : null,
        ]);
    }
}
