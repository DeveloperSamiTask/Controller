<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Family;
use App\Models\Product;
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
        return view('products.index', compact('title', 'categories', 'measures', 'families'));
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

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Producto agregado exitosamente'
        ]);
    }


    public function update(Request $request, Product $product)
    {
        $product = Product::findOrFail($request->productId);
        $product->sku_starsoft = $request->sku_starsoft;
        $product->description = $request->description;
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
