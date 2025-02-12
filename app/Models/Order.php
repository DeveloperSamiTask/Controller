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
        $orders = self::whereBetween('created_at', [$startDate, $endDate])->get();

        $data = [];

        foreach ($orders as $row) {
            $data[] = [
                'id' => $row->id,
                'code' => $row->code,
                'module' => optional($row->module)->name,
                'module_id' => $row->module_id,
                'kiosk' => optional($row->kiosk)->name,
                'kiosk_id' => $row->kiosk_id,
                'date' => Carbon::parse($row->created_at)->format('d-M-Y'),
                'status' => $row->status,
            ];
        }

        return $data;
    }
}
