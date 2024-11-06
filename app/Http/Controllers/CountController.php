<?php

namespace App\Http\Controllers;

use App\Models\Kiosk;
use App\Models\Module;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CountController extends Controller
{
    public function index()
    {
        $title = 'Conteo';
        $kiosks = Kiosk::countKiosk();
        return view('count.index', compact('title', 'kiosks'));
    }

    public function listProducts()
    {
        $moduleId = request('module');
        $kioskId = request('kiosk');
        $recordDate = Carbon::createFromFormat('d-m-Y', request('date'))->format('Y-m-d'); // Convertir la fecha
        $tableName = request('table');

        $kiosk = Kiosk::find($kioskId);

        if (!$kiosk) {
            return response()->json(['error' => 'Kiosk not found'], 404);
        }

        $productIds = $kiosk->products()->pluck('id');

        $records = $productIds->map(function ($productId) use ($moduleId, $kioskId, $recordDate) {
            return [
                'module_id' => $moduleId,
                'kiosk_id' => $kioskId,
                'product_id' => $productId,
                'quantity' => 0,
                'record' => $recordDate,
                'user' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->toArray();

        // Inserta o actualiza solo si no existe un registro idéntico
        DB::table($tableName)->upsert($records, ['kiosk_id', 'product_id', 'record']);

        // Retorna los registros actualizados
        return DB::table($tableName)
            ->where('kiosk_id', $kioskId)
            ->where('record', $recordDate)
            ->get();
    }
}
