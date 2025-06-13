<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    use HasFactory;
    protected $fillable = ['code', 'user_id', 'origin_module_id', 'origin_kiosk_id', 'destination_module_id', 'destination_kiosk_id', 'date', 'status', 'type_movement'];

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

    public static function show()
    {
        $transfers = self::all();

        $data = [];

        foreach ($transfers as $row) {
            $data[] = [
                'id' => $row->id,
                'code' => $row->code,
                'user' => 1,
                'user_id' => $row->user_id,
                'originModule' => optional($row->originModule)->name,
                'origin_module_id' => $row->origin_module_id,
                'originKiosk' => optional($row->originKiosk)->name,
                'origin_kiosk_id' => $row->origin_kiosk_id,
                'destinationModule' => optional($row->destinationModule)->name,
                'destination_module_id' => $row->destination_module_id,
                'destinationKiosk' => optional($row->destinationKiosk)->name,
                'destination_kiosk_id' => $row->destination_kiosk_id,
                'date' => Carbon::parse($row->date)->format('d-M-Y'),
                'status' => $row->status,
            ];
        }

        return $data;
    }
}
