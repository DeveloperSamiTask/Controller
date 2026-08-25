<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Family;
use App\Models\Kiosk;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\UnitMeasurement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use SebastianBergmann\CodeCoverage\Report\Xml\Unit;

class ProductController extends Controller
{

    public function index()
    {
        $title = 'Productos';
        $categories = Category::all();
        $families = Family::all();
        $measures = UnitMeasurement::all();
        $productGroups = ProductGroup::all();
        $kiosks = Kiosk::get(['id', 'name']);
        return view('products.index', compact('title', 'categories', 'measures', 'productGroups', 'families', 'kiosks'));
    }

    public function show()
    {
        $products = Product::show();
        return response()->json(['data' => $products]);
    }

    public function store(Request $request)
    {
        $product = new Product;
        $product->sku_starsoft = $request->sku_starsoft;
        $product->description = $request->description;
        $product->group_id = $request->product_group;
        $product->unit_measure = $request->measure;
        $product->category_code = $request->category;
        $product->family_code = $request->family;
        $product->line_code = $request->line;
        $product->group_code = $request->group;
        $product->parafait_description = $request->d_parafait;
        $product->description_book = $request->d_book;
        // Primero guardamos el producto para obtener el ID
        $product->save();

        // Concatenamos los campos deseados y el ID del registro para el campo SKU
        $product->sku = $request->category . $request->family . $request->line . $request->group . $product->id;

        // Guardamos nuevamente para actualizar el SKU
        $product->save();

        // Se asignan los productos a los kiskos en la tabla pivot kiosk_product
        // $product->kiosks()->attach($request->kiosk);

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Producto agregado exitosamente'
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'Selecciona un archivo de Excel.',
            'file.mimes' => 'El archivo debe ser XLSX, XLS o CSV.',
            'file.max' => 'El archivo no puede pesar más de 5 MB.',
        ]);

        try {
            $sheet = IOFactory::load($request->file('file')->getRealPath())
                ->getActiveSheet()
                ->toArray(null, true, true, false);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'No se pudo leer el archivo. Verifica que sea un Excel válido.',
            ], 422);
        }

        if (empty($sheet)) {
            return response()->json(['message' => 'El archivo está vacío.'], 422);
        }

        $header = collect($sheet[0])->map(function ($value) {
            return Str::upper(trim((string) $value));
        });
        $nameColumn = $header->search('NOMBRE');

        if ($nameColumn === false) {
            return response()->json([
                'message' => 'La primera fila del archivo debe contener una columna llamada NOMBRE.',
            ], 422);
        }

        $names = collect(array_slice($sheet, 1))
            ->map(fn($row) => trim((string) ($row[$nameColumn] ?? '')))
            ->filter()
            ->values();

        if ($names->isEmpty()) {
            return response()->json(['message' => 'No se encontraron nombres de productos.'], 422);
        }

        if ($names->count() > 2000) {
            return response()->json(['message' => 'El archivo no puede tener más de 2000 productos.'], 422);
        }

        $existingNames = Product::pluck('description')
            ->mapWithKeys(fn($name) => [Str::lower(trim($name)) => true])
            ->all();
        $seenNames = [];
        $duplicates = [];
        $namesToImport = [];

        foreach ($names as $name) {
            $normalizedName = Str::lower($name);

            if (isset($existingNames[$normalizedName]) || isset($seenNames[$normalizedName])) {
                $duplicates[] = $name;
                continue;
            }

            $seenNames[$normalizedName] = true;
            $namesToImport[] = $name;
        }

        $category = Category::where('code', '02')->first();
        $family = Family::where('code', '07')->first();
        $line = \App\Models\Line::where('code', '048')
            ->where('family_code', '07')
            ->first();
        $group = \App\Models\Group::where('code', '0203')
            ->where('family_code', '07')
            ->where('line_code', '048')
            ->first();
        $measure = UnitMeasurement::where('code', 'NIU')->first();
        $productGroup = ProductGroup::find(38);
        $kiosk = Kiosk::where('name', 'TIENDITA')->first();

        if (!$category || !$family || !$line || !$group || !$measure || !$productGroup || !$kiosk) {
            return response()->json([
                'message' => 'No se encontraron todos los valores predeterminados necesarios para importar.',
            ], 422);
        }

        DB::transaction(function () use (
            $namesToImport,
            $category,
            $family,
            $line,
            $group,
            $measure,
            $productGroup,
            $kiosk
        ) {
            $nextPosition = (int) DB::table('kiosk_product')
                ->where('kiosk_id', $kiosk->id)
                ->orderByDesc('position')
                ->lockForUpdate()
                ->value('position') + 1;

            foreach ($namesToImport as $name) {
                $product = Product::create([
                    'description' => $name,
                    'group_id' => $productGroup->id,
                    'unit_measure' => $measure->code,
                    'category_code' => $category->code,
                    'family_code' => $family->code,
                    'line_code' => $line->code,
                    'group_code' => $group->code,
                    'sku_starsoft' => null,
                    'parafait_description' => null,
                    'description_book' => null,
                ]);

                $product->sku = $category->code . $family->code . $line->code . $group->code . $product->id;
                $product->save();

                $product->kiosks()->attach($kiosk->id, [
                    'position' => $nextPosition,
                    'status' => 1,
                ]);
                $nextPosition++;
            }
        });

        return response()->json([
            'success' => true,
            'created' => count($namesToImport),
            'duplicates' => count($duplicates),
            'message' => count($namesToImport) . ' producto(s) importado(s). '
                . count($duplicates) . ' duplicado(s) omitido(s).',
        ]);
    }

    public function update(Request $request)
    {
        $product = Product::findOrFail($request->productId);
        $product->sku_starsoft = $request->sku_starsoft;
        $product->description = $request->description;
        $product->group_id = $request->product_group;
        $product->unit_measure = $request->measure;
        $product->category_code = $request->category;
        $product->family_code = $request->family;
        $product->line_code = $request->line;
        $product->group_code = $request->group;
        $product->parafait_description = $request->d_parafait;
        $product->description_book = $request->d_book;

        $product->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Producto actualizado exitosamente'
        ]);
    }

    public function updatePosition(Request $request)
    {
        $kiosk = Kiosk::findOrFail($request->kioskId);

        // // Actualizar la posición del producto específico
        // $kiosk->products()->updateExistingPivot($request->productId, [
        //     'position' => $request->position,
        // ]);

        // Obtener todos los productos relacionados con el kiosco
        $products = $kiosk->products()->get();
        $productId = $request->productId;  // El ID del producto a mover
        $newPosition = $request->position;

        if ($newPosition < 1 || $newPosition > $products->count()) {
            return response()->json([
                'success' => true,
                'icon' => 'error',
                'message' => 'Posision fuera de rango'
            ]);
        }

        $productToMove = $products->firstWhere('id', $productId);
        $currentPosition = $productToMove->pivot->position;

        if ($currentPosition == $newPosition) {
            return response()->json([
                'success' => true,
                'icon' => 'warning',
                'message' => 'El producto ya se encuentra en esa posicion'
            ]);
        }

        if ($newPosition < $currentPosition) {
            // Mover hacia arriba: Aumentar posiciones de los productos en el rango afectado
            $kiosk->products()->where('position', '>=', $newPosition)
                ->where('position', '<', $currentPosition)
                ->increment('position');
        } else {
            // Mover hacia abajo: Disminuir posiciones de los productos en el rango afectado
            $kiosk->products()->where('position', '>', $currentPosition)
                ->where('position', '<=', $newPosition)
                ->decrement('position');
        }

        // Finalmente, actualizar la posición del producto que estamos moviendo
        $productToMove->pivot->position = $newPosition;
        $productToMove->pivot->save();

        // Asegurarnos de que las posiciones se actualicen correctamente en la base de datos
        // Esto asegura que todas las posiciones se mantengan consecutivas sin huecos
        $kiosk->products()->orderBy('position')->get()->each(function ($product, $index) {
            $product->pivot->position = $index + 1;
            $product->pivot->save();
        });


        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Posision actualizada exitosamente'
        ]);
    }

    public function updateStatus(Request $request)
    {
        $kiosk = Kiosk::findOrFail($request->kiosk);
        $kiosk->products()->updateExistingPivot($request->product, [
            'status' => $request->status == 'active' ? 1 : 0,
        ]);

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Producto actualizado exitosamente'
        ]);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Producto eliminado exitosamente'
        ]);
    }
}
