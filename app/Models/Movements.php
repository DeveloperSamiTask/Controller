<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movements extends Model
{
    use HasFactory;

    protected $table = 'movements';

    protected $fillable = [
        'user_id',
        'module_id',
        'kiosk_id',
        'product_id',
        'type',
        'note',
        'quantity',
        'movement_date',
        'doc_type',
        'doc_serie',
        'doc_file',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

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

    public static function list($stardate, $enddate)
    {
        $query = self::where('movement_date', '>=', $stardate)
            ->where('movement_date', '<=', $enddate)
            ->orderBy('movement_date', 'desc');

        $data = [];

        foreach ($query as $row) {
            $data[] = [
                'id' => $row->id,
                'user' => $row->user->name,
                'module' => $row->module->name,
                'kiosk' => $row->kiosk->name,
                'product' => $row->product->name,
                'type' => $row->type,
                'note' => $row->note,
                'quantity' => $row->quantity,
                'movement_date' => $row->movement_date,
                'doc_type' => $row->doc_type,
                'doc_serie' => $row->doc_serie,
                'doc_file' => $row->doc_file
            ];
        }

        return $data;
    }
}
