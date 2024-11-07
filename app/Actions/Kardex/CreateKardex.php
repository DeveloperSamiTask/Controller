<?php

namespace App\Actions\Task;

use App\Models\Entry;
use App\Models\Kardex;
use App\Models\Kiosk;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CreateKardex
{
    public function create(Kiosk $kiosk, Product $product, $quantity, $code): Kardex
    {
        return DB::transaction(function () use ($kiosk, $product, $quantity, $code) {
            $kardex = new kardex();
            $kardex->module_id = $kiosk->module;
            $kardex->kiosk_id = $kiosk->id;
            $kardex->product_id = $product->id;
            $kardex->date = now();
            // $kardex->concept = 'INGRESO';
            $kardex->code = $code;
            // $kardex->previous_quantity = $ant_unit;
            // $kardex->quantity = $request->unit;
            // $kardex->current_quantity = $stock->stock_unit;
            $kardex->save();

            return "";
        });
    }
}
