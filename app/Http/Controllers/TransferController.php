<?php

namespace App\Http\Controllers;

use App\Actions\Kardex\CreateKardex;
use App\Models\Module;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TransferController extends Controller
{
    public function index()
    {
        $title = 'Transferencia';
        $modules = Module::get(['id', 'name']);
        return view('transfer.index', compact('title', 'modules'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {

        $transfer = new Transfer();
        $transfer->user_id = 1;
        $transfer->origin_module_id = $request->originModule;
        $transfer->origin_kiosk_id = $request->originKiosk;
        $transfer->destination_module_id = $request->destinationModule;
        $transfer->destination_kiosk_id = $request->destinationKiosk;
        $transfer->date = $request->date;
        $transfer->status = true;
        $transfer->save();
        $transfer->code = now()->format('Ymd') . $transfer->id . $transfer->origin_kiosk_id . $transfer->destination_kiosk_id;
        $transfer->save();

        foreach($request->productList as $product){
            $transfer->details()->create([
                'product_id' => $product[0],
                'quantity' => $product[2],
            ]);

            (new CreateKardex)->create($transfer->origin_kiosk_id, $product[0], $product[0], 'SALIDA - TRASLADO', $transfer->code);
            (new CreateKardex)->create($transfer->destination_kiosk_id, $product[0], $product[0], 'INGRESO - TRASLADO', $transfer->code);
        }

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Traslado agregado exitosamente',
        ]);
    }

    public function show()
    {
        $transfers = Transfer::show();
        return response()->json(['data' => $transfers]);
    }

    public function edit(Transfer $transfer)
    {
        //
    }

    public function update(Request $request, Transfer $transfer)
    {
        //
    }

    public function destroy(Transfer $transfer)
    {
        //
    }
}
