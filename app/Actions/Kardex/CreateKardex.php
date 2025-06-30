<?php

namespace App\Actions\Kardex;

use App\Models\Entry;
use App\Models\Kardex;
use App\Models\Kiosk;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreateKardex
{
    public function create($kiosk, $product, $quantity, $concept, $code = null, $date_emision): Kardex
    {
        return DB::transaction(function () use ($kiosk, $product, $quantity, $concept, $code, $date_emision) {

            $kiosk  = Kiosk::find($kiosk);

            $lastKardex = Kardex::where('kiosk_id', $kiosk->id)
                ->where('product_id', $product)
                ->where('module_id', $kiosk->module_id)
                ->latest()  // Obtenemos el último registro
                ->first();  // Solo el primero, es decir, el más reciente

            // Si no existe un registro anterior, asignamos 0 como cantidad anterior
            $ant_unit = $lastKardex ? $lastKardex->current_quantity : 0;

            $conceptOperations = [
                'CONTEO' => fn($quantity) => $quantity,
                'INGRESO - ALMACEN' => fn($quantity) => $ant_unit + $quantity,
                'INGRESO - TRASLADO' => fn($quantity) => $ant_unit + $quantity,
                'INGRESO DIRECTO' => fn($quantity) => $ant_unit + $quantity,
                'SALIDA - TRASLADO' => fn($quantity) => $ant_unit - $quantity,
                'SALIDA DIRECTA' => fn($quantity) => $ant_unit - $quantity,
            ];


            $kardex = new kardex();
            $kardex->user_id = 1; // $kiosk->user_id;
            $kardex->module_id = $kiosk->module_id;
            $kardex->kiosk_id = $kiosk->id;
            $kardex->product_id = $product;
            $kardex->date = $date_emision;
            $kardex->concept = $concept;
            $kardex->code = $code;
            $kardex->previous_quantity = $ant_unit;
            $kardex->quantity = $quantity;
            $kardex->current_quantity = $conceptOperations[$concept]($quantity) ?? $ant_unit;;
            $kardex->save();

            return $kardex;
        });
    }
}
