<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetails extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'order_id', 'product_id', 'quantity', 'observation'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public static function show($order_id)
    {
        $orderDetails = self::where('order_id', $order_id)->get();

        $data = [];

        foreach ($orderDetails as $row) {
            $data[] = [
                'id' => $row->id,
                'order' => optional($row->order)->name,
                'order_id' => $row->order_id,
                'product' => optional($row->product)->description,
                'product_id' => $row->product_id,
                'quantity' => $row->quantity,
                'measure' => optional($row->product->measure)->name,
                'observation' => $row->observation,
                'user' => $row->user_id,
                'status' => $row->order->status,
            ];
        }

        return $data;
    }
}
