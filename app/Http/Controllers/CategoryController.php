<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $title = 'Categorias';
        // $categories = Category::get();
        return view('categories.index', compact('title'));
    }

    public function show()
    {
        $categories = Category::show();
        return response()->json(['data' => $categories]);
    }

    public function store(Request $request)
    {
        return response()->json($request);

        $category = new Category;
        $category->name = $request->name;

        // Generar el código con el id usando `str_pad` en el primer save
        $category->save();
        $category->code = str_pad($category->id, 2, '0', STR_PAD_LEFT);
        $category->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Categoría agregada exitosamente'
        ]);
    }

    public function update(Request $request)
    {
        $category = Category::findOrFail($request->categoryId);

        $category->name = $request->name;

        $category->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Categoría actualizada exitosamente'
        ]);
    }
    public function destroy(Category $category)
    {
        //
    }
}
