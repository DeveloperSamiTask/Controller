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

    public function listProducts(Request $request)
    {
        // Validación de parámetros de entrada
        $validated = $request->validate([
            'module' => 'required|integer',
            'kiosk' => 'required|integer',
            'date' => 'required|date_format:d-m-Y',
            'table' => 'required|string',
        ]);

        // Obtener los parámetros validados
        $moduleId = $validated['module'];
        $kioskId = $validated['kiosk'];
        $recordDate = Carbon::createFromFormat('d-m-Y', $validated['date'])->format('Y-m-d'); // Convertir la fecha
        $tableName = $validated['table'];

        // Buscar el Kiosk
        $kiosk = Kiosk::find($kioskId);

        // Si no se encuentra el Kiosk, retornar un error
        if (!$kiosk) {
            return response()->json(['error' => 'Kiosk not found'], 404);
        }

        // Obtener los productos del Kiosk con status = 1 y ordenados por position
        $productIds = $kiosk->products()->where('kiosk_product.status', 1)
            ->orderBy('kiosk_product.position')
            ->pluck('id');

        // Si no hay productos activos, retornar respuesta vacía o mensaje
        if ($productIds->isEmpty()) {
            return response()->json(['message' => 'No se encontraron productos activos para este quiosco.'], 404);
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

        // Inserción de los nuevos registros con transacciones
        if (!empty($newRecords)) {
            try {
                DB::beginTransaction();

                // Insertar solo los nuevos registros
                DB::table($tableName)->insertOrIgnore($newRecords);

                // Commit de la transacción si todo va bien
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['error' => 'An error occurred while processing your request.'], 500);
            }
        }

        // Obtener los registros del día actual para el kiosk
        $records = DB::table($tableName)
            ->where('kiosk_id', $kioskId)
            ->where('record', $recordDate)
            ->get();

        // Obtener todos los productos en un solo query
        $products = Product::whereIn('id', $records->pluck('product_id'))->get()->keyBy('id');

        // Agregar el nombre del producto a cada registro
        $recordsWithProductName = $records->map(function ($record) use ($products) {
            $product = $products->get($record->product_id);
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

    public function report() {}
}
