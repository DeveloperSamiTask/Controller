<?php

namespace App\Http\Controllers;

use App\Models\ProductGroup;
use Illuminate\Http\Request;

class ProductGroupController extends Controller
{
    public function index()
    {
        $title = 'Grupo de productos';
        return view('productGroups.index', compact('title'));
    }

    public function show()
    {
        $productGroups = ProductGroup::show();
        return response()->json(['data' => $productGroups]);
    }

    public function store(Request $request)
    {
        $productGroup = new ProductGroup;
        $productGroup->name = $request->name;
        $productGroup->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Grupo de producto agregado exitosamente'
        ]);
    }

    public function update(Request $request)
    {
        $productGroup = ProductGroup::findOrFail($request->productGroupsId);
        $productGroup->name = $request->name;
        $productGroup->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Grupo de producto actualizado exitosamente'
        ]);
    }
    public function destroy(ProductGroup $productGroup)
    {
        //
    }
}
