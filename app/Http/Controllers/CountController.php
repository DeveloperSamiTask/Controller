<?php

namespace App\Http\Controllers;

use App\Actions\Kardex\CreateKardex;
use App\Models\Kiosk;
use App\Models\Module;
use App\Models\Product;
use Carbon\Carbon;
use DateTime;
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
            (new CreateKardex)->create($tableModule->kiosk_id, $tableModule->product_id, $newValue, 'CONTEO', null, $tableModule->record);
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

    public function report()
    {
        $title = 'Reporte Conteo Diario';

        $kiosks = Module::countModule();

        return view('count.report', compact('title', 'kiosks'));
    }

    public function dailyCount(Request $request)
    {

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDateString = Carbon::parse($request->input('start_date'))->startOfDay();
            $endDateString = Carbon::parse($request->input('end_date'))->endOfDay();
        } else {
            // Fecha del inicio de ayer (00:00:00)
            $startDate = new DateTime();
            $startDate->modify('-2 day'); // Día anterior
            $startDate->setTime(0, 0, 0);
            $startDateString = $startDate->format('Y-m-d H:i:s');

            // Fecha del fin de ayer (23:59:59)
            $endDate = new DateTime();
            $endDate->modify('2 day'); // Día anterior
            $endDate->setTime(23, 59, 59);
            $endDateString = $endDate->format('Y-m-d H:i:s');
        }


        $table = $request->module;

        $data = DB::table($table)
            ->join('kiosks', "$table.kiosk_id", '=', 'kiosks.id') // Relación con kiosks
            ->join('products', "$table.product_id", '=', 'products.id') // Relación con products
            ->join('users', "$table.user", '=', 'users.id') // Relación con usuarios
            ->join('kiosk_product', function ($join) use ($table) {
                $join->on("$table.kiosk_id", '=', 'kiosk_product.kiosk_id')
                    ->on("$table.product_id", '=', 'kiosk_product.product_id'); // Relación con posición
            })
            ->whereBetween("$table.record", [$startDateString, $endDateString]) // Rango de fechas
            ->select(
                "$table.id", // ID principal
                'products.sku', // SKU del producto
                'products.description as product', // Nombre del producto
                "$table.quantity", // Cantidad
                'kiosks.name as kiosk', // Nombre del kiosko
                'users.name as user', // Nombre del usuario
                "$table.record as date", // Fecha del registro
                'kiosk_product.position' // Posición del producto en el kiosko
            )
            ->orderBy('kiosk_product.position') // Ordenar por posición
            ->orderBy("$table.record") // Luego ordenar por nombre del producto
            ->get();

        // Retornar los datos en formato JSON
        return response()->json(['data' => $data]);
    }

    public function indexController()
    {
        $title = 'Conteo';
        $kiosks = Kiosk::countKiosk();

        return view('count.indexController', compact('title', 'kiosks'));
    }
}
