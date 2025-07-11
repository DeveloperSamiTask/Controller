<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Transfer extends Model
{
    use HasFactory;
    protected $fillable = ['code', 'user_id', 'origin_module_id', 'origin_kiosk_id', 'destination_module_id', 'destination_kiosk_id', 'date', 'status', 'type_movement', 'movement_detail'];

    protected $casts = [
        'date' => 'date',
    ];

    public function originModule()
    {
        return $this->belongsTo(Module::class, 'origin_module_id');
    }

    public function originKiosk()
    {
        return $this->belongsTo(Kiosk::class, 'origin_kiosk_id');
    }

    public function destinationModule()
    {
        return $this->belongsTo(Module::class, 'destination_module_id');
    }

    public function destinationKiosk()
    {
        return $this->belongsTo(Kiosk::class, 'destination_kiosk_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(TransferDetails::class);
    }

    public function movement_c()
    {
        return $this->belongsTo(MovementCategory::class, 'type_movement');
    }

    public function movement_t()
    {
        return $this->belongsTo(MovementType::class, 'movement_detail');
    }

    public static function show($startDate, $endDate)
    {
        $allowedKiosks = explode(',', auth()->user()->kiosks_allowed);

        $transfers = self::with([
            'user',
            'movement_c',
            'originModule',
            'originKiosk',
            'destinationModule',
            'destinationKiosk',
        ])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where(function ($query) use ($allowedKiosks) {
                $query->whereIn('origin_kiosk_id', $allowedKiosks)
                    ->orWhereIn('destination_kiosk_id', $allowedKiosks);
            })
            ->orderByDesc('id')
            ->get();

        Log::info("Kiosks permitidos", $allowedKiosks);

        return $transfers->map(fn($row) => [
            'id' => $row->id,
            'code' => $row->code,
            'user' => optional($row->user)->name,
            'user_id' => $row->user_id,
            'movement_c' => optional($row->movement_c)->name,
            'originModule' => optional($row->originModule)->name,
            'origin_module_id' => $row->origin_module_id,
            'originKiosk' => optional($row->originKiosk)->name,
            'origin_kiosk_id' => $row->origin_kiosk_id,
            'destinationModule' => optional($row->destinationModule)->name,
            'destination_module_id' => $row->destination_module_id,
            'destinationKiosk' => optional($row->destinationKiosk)->name,
            'destination_kiosk_id' => $row->destination_kiosk_id,
            'date' => Carbon::parse($row->date)->format('d-M-Y'),
            'created' => Carbon::parse($row->created_at)->format('d-M-Y H:i'),
            'status' => $row->status,
        ]);
    }
}
