<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransferDetails extends Model
{
    use HasFactory;
    protected $fillable = ['transfer_id', 'product_id', 'quantity'];

    public function transfer()
    {
        return $this->belongsTo(Transfer::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public static function show($transfer_id)
    {
        $transferDetails = self::where('transfer_id', $transfer_id)->get();

        $data = [];

        foreach ($transferDetails as $row) {
            $data[] = [
                'id' => $row->id,
                'product' => optional($row->product)->description,
                'product_id' => $row->product_id,
                'quantity' => $row->quantity,
            ];
        }

        return $data;
    }

}
