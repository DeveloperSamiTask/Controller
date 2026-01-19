<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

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

    public static function showTransferReport($start, $end, $module_id = null, $kiosk_id = null)
    {
        $query = self::select(
            'transfer_details.id',
            'transfer_details.quantity',
            'transfers.code',
            'transfers.type_movement',
            'transfers.date',
            'transfers.created_at as date_emision',
            'users.name as user_name',

            // Movement Type y Category
            'movement_types.name as movement_type_name',
            'movement_categories.name as movement_category_name',

            // Módulos
            'module_origin.name as origin_module',
            'module_destination.name as destination_module',

            // Kioscos
            'kiosk_origin.name as origin_kiosk',
            'kiosk_destination.name as destination_kiosk',

            // Producto
            'products.description as product',

            // Concepto según tipo de movimiento
            DB::raw("CASE
            WHEN transfers.type_movement = 1 THEN 'TRASLADO'
            WHEN transfers.type_movement = 2 THEN 'INGRESO DIRECTO'
            WHEN transfers.type_movement = 3 THEN 'SALIDA DIRECTA'
            ELSE 'DESCONOCIDO'
        END as concept")
        )
            ->join('transfers', 'transfer_details.transfer_id', '=', 'transfers.id')
            ->join('users', 'transfers.user_id', '=', 'users.id')

            // ✅ CORREGIDO - Obtener category a través de movement_types
            ->leftJoin('movement_types', 'transfers.movement_detail', '=', 'movement_types.id')
            ->leftJoin('movement_categories', 'movement_types.category_id', '=', 'movement_categories.id')

            // LEFT JOIN para módulos
            ->leftJoin('modules as module_origin', 'transfers.origin_module_id', '=', 'module_origin.id')
            ->leftJoin('modules as module_destination', 'transfers.destination_module_id', '=', 'module_destination.id')

            // LEFT JOIN para kioscos
            ->leftJoin('kiosks as kiosk_origin', 'transfers.origin_kiosk_id', '=', 'kiosk_origin.id')
            ->leftJoin('kiosks as kiosk_destination', 'transfers.destination_kiosk_id', '=', 'kiosk_destination.id')

            // JOIN con productos
            ->join('products', 'transfer_details.product_id', '=', 'products.id')

            // Filtro de fechas
            ->whereBetween('transfers.date', [$start, $end]);

        if ($module_id) {
            $query->where(function ($q) use ($module_id) {
                $q->where('transfers.origin_module_id', $module_id)
                    ->orWhere('transfers.destination_module_id', $module_id);
            });
        }

        if ($kiosk_id) {
            $query->where(function ($q) use ($kiosk_id) {
                $q->where('transfers.origin_kiosk_id', $kiosk_id)
                    ->orWhere('transfers.destination_kiosk_id', $kiosk_id);
            });
        }

        return $query->orderBy('transfers.date', 'desc')
            ->orderBy('transfers.created_at', 'desc')
            ->get()
            ->map(function ($item) {
                $item->date = Carbon::parse($item->date)->format('d/m/Y');
                $item->date_emision = Carbon::parse($item->date_emision)->format('d/m/Y H:i');

                if ($item->type_movement == 1) {
                    $item->module = ($item->origin_module ?? 'N/A') . ' → ' . ($item->destination_module ?? 'N/A');
                    $item->kiosk = ($item->origin_kiosk ?? 'N/A') . ' → ' . ($item->destination_kiosk ?? 'N/A');
                } elseif ($item->type_movement == 2) {
                    $item->module = $item->destination_module ?? 'N/A';
                    $item->kiosk = $item->destination_kiosk ?? 'N/A';
                } elseif ($item->type_movement == 3) {
                    $item->module = $item->origin_module ?? 'N/A';
                    $item->kiosk = $item->origin_kiosk ?? 'N/A';
                }

                $item->quantity = number_format($item->quantity, 2);

                unset($item->origin_module);
                unset($item->destination_module);
                unset($item->origin_kiosk);
                unset($item->destination_kiosk);
                unset($item->type_movement);

                return $item;
            });
    }
}
