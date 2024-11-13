<?php

namespace App\Http\Controllers;

use App\Models\Formula;
use App\Models\Kiosk;
use App\Models\Product;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class RecipesController extends Controller
{
    public function index()
    {
        $title = 'Recipes';
        $kiosks = Kiosk::all();
        return view('recipes.list', compact('title', 'kiosks'));
    }

    public function show()
    {
        $recipes = Recipe::show();
        return response()->json(['data' => $recipes]);
    }

    public function store(Request $request)
    {
        $recipe = new Recipe();
        $recipe->kiosk_id = $request->kioskId;
        $recipe->name = $request->name;
        $recipe->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Receta Agregada exitosamente'
        ]);
    }

    public function update(Request $request)
    {
        $recipe = Recipe::find($request->recipeId);
        $recipe->kiosk_id = $request->kioskId;
        $recipe->name = $request->name;
        $recipe->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Receta actualizada exitosamente'
        ]);
    }

    public function delete($recipeId)
    {
        $recipe = Recipe::find($recipeId);
        $recipe->delete();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Receta eliminada exitosamente'
        ]);
    }


    public function formula()
    {
        $title = 'Formula';
        $kiosks = Kiosk::all();

        return view('recipes.formula', compact('title', 'kiosks'));
    }

    public function searchByKiosk(Request $request)
    {
        $kiosk = Recipe::where('kiosk_id', $request->kiosk)->get();
        return response()->json($kiosk);
    }

    public function formulaProducts(Request $request)
    {
        // Primero, obtenemos la receta específica
        $recipeId = $request->input('recipe');

        // Obtenemos todos los productos que están en la receta, junto con su nombre y medida
        $formulaItems = Formula::where('recipe_id', $recipeId)
            ->with('product:id,description,unit_measure,sku_starsoft')
            ->get();

        // Productos que ya están en la receta
        $recipeProducts = $formulaItems->map(function ($item) {
            return [
                'id' => $item->product->id,
                'sku' => $item->product->sku_starsoft,
                'name' => $item->product->description,
                'measure' => $item->product->unit_measure,
                'quantity' => $item->quantity,
            ];
        });

        // Obtenemos todos los productos que no están en la receta para mostrarlos en el select
        $selectProducts = Product::whereDoesntHave('formulas', function ($query) use ($recipeId) {
            $query->where('recipe_id', $recipeId);
        })->get(['id', 'description']);

        // Retornamos los datos como JSON
        return response()->json([
            'data' => $recipeProducts, // Para el datatable
            'selectProducts' => $selectProducts, // Para el select
        ]);
    }

    public function insertFormula(Request $request)
    {
        // Obtén el ID de la receta y el arreglo de productos desde el request
        $recipeId = $request->input('recipe'); // ID de la receta
        $products = $request->input('products'); // Array de IDs de productos seleccionados

        // Verifica si el array de productos está vacío
        if (empty($products)) {
            return response()->json([
                'icon' => 'error',
                'message' => 'No se seleccionaron productos.',
            ], 400);
        }

        // Itera sobre cada producto y crea un nuevo registro en la tabla Formula
        foreach ($products as $productId) {
            Formula::create([
                'recipe_id' => $recipeId,
                'product_id' => $productId,
                'quantity' => 1, // Puedes cambiar este valor o pasarlo desde el frontend
            ]);
        }

        // Retorna una respuesta de éxito
        return response()->json([
            'icon' => 'success',
            'message' => 'Productos agregados correctamente.',
        ]);
    }
    public function updateQuantity(Request $request)
    {
        // Obtén el ID del producto y la cantidad desde el request
        $recipeId = $request->input('recipeId'); // ID de la receta
        $productId = $request->input('productId'); // ID del producto
        $quantity = $request->input('quantity'); // Cantidad del producto

        // Verifica si la cantidad es mayor que 0
        if ($quantity <= 0) {
            return response()->json([
                'icon' => 'error',
                'message' => 'La cantidad debe ser mayor que 0.',
            ]);
        }

        // Actualiza el registro en la tabla Formula
        Formula::where('product_id', $productId)->where('recipe_id', $recipeId)
            ->update([
                'quantity' => $quantity,
            ]);

        // Retorna una respuesta de éxito
        return response()->json([
            'icon' => 'success',
            'message' => 'Cantidad actualizada correctamente.',
        ]);
    }


    /** Sales **/

    public function sales(Request $request)
    {
        $title = 'Ventas';
        $kiosks = Kiosk::all();

        return view('recipes.sales', compact('title', 'kiosks'));
    }

    public function getFormulas(Request $request)
    {
        $kiosk = Kiosk::select('id', 'name')->find($request->kiosk);

        $formulas = Recipe::where('kiosk_id', $kiosk->id)
            ->with([
                'ingredients' => function ($query) {
                    $query->select('id', 'recipe_id', 'product_id', 'quantity');
                },
                'ingredients.product' => function ($query) {
                    $query->select('id', 'sku', 'description', 'unit_measure');
                }
            ])
            ->get();

        return response()->json(['data' => $formulas, 'kiosk' => $kiosk]);
    }
}
