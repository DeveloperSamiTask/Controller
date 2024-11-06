<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Family;
use App\Models\Kiosk;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\UnitMeasurement;
use Illuminate\Http\Request;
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
        $product->position = Product::count() + 1;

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
        $product = Product::findOrFail($request->productId);
        $newPosition = $request->position;
        $groupId = $product->group_id;  // Guardamos el grupo del producto

        if ($product->position != $newPosition) {
            if ($newPosition > $product->position) {
                Product::where('group_id', $groupId)
                    ->where('position', '>', $product->position)
                    ->where('position', '<=', $newPosition)
                    ->decrement('position'); // Disminuye la posición de los productos en ese rango
            }
            else {
                Product::where('group_id', $groupId)
                    ->where('position', '<', $product->position)
                    ->where('position', '>=', $newPosition)
                    ->increment('position'); // Aumenta la posición de los productos en ese rango
            }
            $product->position = $newPosition;
            $product->save();
        }

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Producto actualizado exitosamente'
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
