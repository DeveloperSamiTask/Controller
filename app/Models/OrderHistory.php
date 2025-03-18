<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderHistory extends Model
{
    use HasFactory;

    protected $table = 'order_history';
    protected $fillable = [
        'order_id',
        'product_id',
        'event_type',
        'previous_quantity',
        'new_quantity',
        'approved_by',
        'reason'
    ];

    protected $appends = ['event_text'];


    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getEventTextAttribute()
    {
        return match ($this->event_type) {
            'order_created' => 'Orden creada',
            'product_increased' => 'Aumento de producto',
            'product_decreased' => 'Disminución de producto',
            'product_removed' => 'Eliminación de producto',
            'order_authorized' => 'Pedido autorizado',
            'order_received' => 'Pedido recibido',
            'order_canceled' => 'Pedido cancelado',
            default => 'Evento desconocido'
        };
    }

    public static function show($id)
    {
        return self::with('supervisor')->where('order_id', $id)
            ->with('product')
            ->orderByDesc('id')
            ->get();
    }
}
