<?php

namespace App\Http\Controllers;

use App\Actions\Kardex\CreateKardex;
use App\Models\Module;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class TransferController extends Controller
{
    public function index()
    {
        $title = 'Transferencia';
        $modules = Module::get(['id', 'name']);
        return view('transfer.index', compact('title', 'modules'));
    }

    public function store(Request $request)
    {
        $type = (int) $request->type_movement;

        $transfer = Transfer::create([
            'user_id' => auth()->id() ?? 1,
            'type_movement' => $type,
            'movement_detail' => $request->movement_detail,
            'date' => $request->date,
            'status' => true,
            'origin_module_id' => $type !== 2 ? $request->originModule : null,
            'origin_kiosk_id' => $type !== 2 ? $request->originKiosk : null,
            'destination_module_id' => $type !== 3 ? $request->destinationModule : null,
            'destination_kiosk_id' => $type !== 3 ? $request->destinationKiosk : null,
        ]);

        // Generar código único
        $transfer->code = $this->generateTransferCode($transfer);
        $transfer->save();

        // Guardar productos y generar kardex
        foreach ($request->productList as $product) {
            $this->storeTransferDetail($transfer, $product);
            $this->registerKardex($transfer, $product);
        }

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => $this->getMovementName($type) . ' agregado exitosamente',
        ]);
    }

    public function show(Request $request)
    {

        $startDate = $request->get('startDate', '2025-01-01');
        $endDate = $request->get('endDate', '2025-01-01');

        $startDate = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
        $endDate = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();

        Log::info("Transfer show", [
            'start' => $startDate->toDateTimeString(),
            'end' => $endDate->toDateTimeString(),
        ]);


        $transfers = Transfer::show($startDate, $endDate);
        return response()->json(['data' => $transfers]);
    }

    private function generateTransferCode(Transfer $transfer): string
    {
        return now()->format('Ymd') .
            $transfer->id .
            ($transfer->origin_kiosk_id ?? '') .
            ($transfer->destination_kiosk_id ?? '');
    }

    private function storeTransferDetail(Transfer $transfer, array $product): void
    {
        $transfer->details()->create([
            'product_id' => $product[0],
            'quantity' => $product[2],
        ]);
    }

    private function registerKardex(Transfer $transfer, array $product): void
    {
        $productId = $product[0];
        $quantity = $product[2];
        $code = $transfer->code;

        match ($transfer->type_movement) {
            1 => $this->createTransferKardex($transfer, $productId, $code), // Traslado
            2 => (new CreateKardex)->create( // Ingreso directo
                $transfer->destination_kiosk_id,
                $productId,
                $quantity,
                'INGRESO DIRECTO',
                $code,
                $transfer->date
            ),
            3 => (new CreateKardex)->create( // Salida directa
                $transfer->origin_kiosk_id,
                $productId,
                $quantity,
                'SALIDA DIRECTA',
                $code,
                $transfer->date
            ),
        };
    }

    private function createTransferKardex(Transfer $transfer, int $productId, string $code): void
    {
        (new CreateKardex)->create(
            $transfer->origin_kiosk_id,
            $productId,
            $productId,
            'SALIDA - TRASLADO',
            $code,
            $transfer->date
        );

        (new CreateKardex)->create(
            $transfer->destination_kiosk_id,
            $productId,
            $productId,
            'INGRESO - TRASLADO',
            $code,
            $transfer->date
        );
    }

    private function getMovementName(int $type): string
    {
        return [
            1 => 'Traslado',
            2 => 'Ingreso Directo',
            3 => 'Salida Directa',
        ][$type] ?? 'Movimiento';
    }
}
