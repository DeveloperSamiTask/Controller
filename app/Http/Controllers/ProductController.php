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
            'status' => $request->status == 'true' ? true : false,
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
