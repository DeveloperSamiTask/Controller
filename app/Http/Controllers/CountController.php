<?php

namespace App\Http\Controllers;

use App\Actions\Kardex\CreateKardex;
use App\Models\Kiosk;
use App\Models\Module;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        // Obtener los parámetros de la solicitud
        $moduleId = request('module');
        $kioskId = request('kiosk');
        $recordDate = Carbon::createFromFormat('d-m-Y', request('date'))->format('Y-m-d'); // Convertir la fecha
        $tableName = request('table');

        // Buscar el Kiosk
        $kiosk = Kiosk::find($kioskId);

        // Si no se encuentra el Kiosk, retornar un error
        if (!$kiosk) {
            return response()->json(['error' => 'Kiosk not found'], 404);
        }

        // Obtener los productos del Kiosk
        $productIds = $kiosk->products()->where('kiosk_product.status', 1)->pluck('id');

        // Si no hay productos activos, retornar respuesta vacía o mensaje
        if ($productIds->isEmpty()) {
            return response()->json(['message' => 'No active products found for this kiosk'], 404);
        }

        // Recolectar los registros a insertar
        $newRecords = [];
        foreach ($productIds as $productId) {
            // Verificar si el registro ya existe para el producto, el kiosk y la fecha
            $existingRecord = DB::table($tableName)
                ->where('kiosk_id', $kioskId)
                ->where('product_id', $productId)
                ->where('record', $recordDate)
                ->exists();

            // Si el registro no existe, lo preparamos para insertar
            if (!$existingRecord) {
                $newRecords[] = [
                    'module_id' => $moduleId,
                    'kiosk_id' => $kioskId,
                    'product_id' => $productId,
                    'quantity' => 0, // Ajustar la cantidad si es necesario
                    'record' => $recordDate,
                    'user' => 1, // Ajusta el valor del usuario según corresponda
                    'observation' => '',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Insertar los nuevos registros si los hay
        if (!empty($newRecords)) {
            DB::table($tableName)->insert($newRecords);
        }

        // Obtener los registros del día actual para el kiosk
        $records = DB::table($tableName)
            ->where('kiosk_id', $kioskId)
            ->where('record', $recordDate)
            ->get();

        // Agregar el nombre del producto a cada registro
        $recordsWithProductName = $records->map(function ($record) {
            $product = Product::find($record->product_id); // Encontrar el producto relacionado
            $record->product_name = $product ? $product->description : 'Producto no encontrado';
            return $record;
        });

        // Retornar los registros con el nombre del producto
        return response()->json($recordsWithProductName);
    }


    public function update(Request $request)
    {
        $recordId = $request->record_id;
        $attribute = $request->attribute;
        $newValue = $request->new_value;

        // Si el atributo es 'quantity', redondeamos el valor
        if ($attribute == 'quantity') {
            // Redondear a dos decimales
            $newValue = round($newValue, 2);
        }

        // Actualizar el registro en la tabla dinámica
        $updated = DB::table($request->table) // Usamos la tabla dinámica proporcionada en la solicitud
            ->where('id', $recordId) // Condición para encontrar el registro
            ->update([$attribute => $newValue]); // Actualizamos el atributo especificado


        if ($attribute == 'quantity') {
            $tableModule = DB::table($request->table)->where('id', $recordId)->first();
            (new CreateKardex)->create($tableModule->kiosk_id, $tableModule->product_id, $newValue, 'CONTEO');
        }

        // Si no se actualizó ningún registro, retornar un error
        if ($updated === 0) {
            return response()->json(['error' => 'Record not found or no changes made'], 404);
        }

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Producto actualizado exitosamente'
        ]);
    }

    public function report(){
        
    }
}
