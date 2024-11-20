<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kardex extends Model
{
    use HasFactory;
    protected $fillable = ['module_id', 'kiosk_id', 'product_id', 'concept', 'code', 'date', 'previous_quantity', 'quantity', 'current_quantity', 'user'];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function kiosk()
    {
        return $this->belongsTo(Kiosk::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public static function show($date_init, $date_finish, $product)
    {
        $dateInit = Carbon::parse($date_init)->format('Y-m-d');
        $dateFinish = Carbon::parse($date_finish)->format('Y-m-d');
        $kardex = self::where('product_id', $product)
                        ->whereBetween('date', [$dateInit, $dateFinish])
                        ->get();
        $data = [];

        foreach ($kardex as $row) {
            $data[] = [
                'id' => $row->id,
                'code' => $row->code,
                'concept' => $row->concept,
                'date' => $row->date,
                'module_id' => $row->module_id,
                'module' => optional($row->module)->name,
                'kiosk_id' => $row->kiosk_id,
                'kiosk' => optional($row->kiosk)->name,
                'product_id' => $row->product_id,
                'product' => optional($row->product)->description,
                'previous_quantity' => $row->previous_quantity,
                'quantity' => $row->quantity,
                'current_quantity' => $row->current_quantity,
            ];
        }

        return $data;
    }

}
