<?php

namespace App\Http\Controllers;

use App\Models\Formula;
use App\Models\Kiosk;
use App\Models\Product;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Schema;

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
        $kiosks = Kiosk::with('module')->get();
        return view('recipes.sales', compact('title', 'kiosks'));
    }

    public function getFormulas(Request $request)
    {
        $kiosk = Kiosk::select('id', 'name')->find($request->kiosk);
        $date = \Carbon\Carbon::createFromFormat('d-m-Y',  $request->date)->toDateString();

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

        // Para cada fórmula, obtenemos la cantidad total vendida en la fecha especificada
        $formulas->each(function ($recipe) use ($date) {
            $recipe->total_quantity_sold = DB::table('recipe_sales')
                ->where('recipe_id', $recipe->id)
                ->where('sale_date', $date)
                ->sum('quantity');
        });

        return response()->json(['data' => $formulas, 'kiosk' => $kiosk]);
    }

    public function insertSales(Request $request)
    {
        $validated = $request->validate([
            'ingredients' => 'required|array|min:1',
            'ingredients.*.id' => 'required|integer|exists:recipes,id',
            'ingredients.*.quantity' => 'required|integer|min:0',
            'table' => 'required|string', // Validación básica para la tabla
            'module' => 'required|integer|exists:modules,id',
            'kiosk' => 'required|integer|exists:kiosks,id',
            'date' => 'required|date_format:d-m-Y',
        ]);

        $tableName = $validated['table'];

        // Verificar si la tabla existe
        if (!Schema::hasTable($tableName)) {
            return response()->json([
                'icon' => 'error',
                'message' => 'La tabla seleccionada no es válida.',
                'errors' => ['table' => ['La tabla seleccionada no existe.']],
            ], 422);
        }

        // Procesar los datos validados
        $ingredients = $validated['ingredients'];
        $module = $validated['module'];
        $kiosk = $validated['kiosk'];
        $date = \Carbon\Carbon::createFromFormat('d-m-Y', $validated['date'])->toDateString();

        $salesData = [];
        $recipeSalesData = [];

        foreach ($ingredients as $ingredient) {
            $recipeId = $ingredient['id'];
            $quantitySold = $ingredient['quantity'];

            // Registrar o actualizar la venta de la receta
            $existingRecipeSale = DB::table('recipe_sales')
                ->where('recipe_id', $recipeId)
                ->where('sale_date', $date)
                ->first();

            if ($existingRecipeSale) {
                // Si ya existe, actualizamos la cantidad total de la receta
                DB::table('recipe_sales')
                    ->where('id', $existingRecipeSale->id)
                    ->update([
                        'quantity' => $quantitySold,  // Reemplazamos la cantidad total
                        'updated_at' => now(),
                    ]);
            } else {
                // Si no existe, insertamos un nuevo registro
                $recipeSalesData[] = [
                    'recipe_id' => $recipeId,
                    'module_id' => $module,
                    'kiosk_id' => $kiosk,
                    'quantity' => $quantitySold,
                    'sale_date' => $date,
                    'user_id' => auth()->id(),
                    'observation' => '',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Obtener los ingredientes de la receta
            $recipeIngredients = DB::table('recipe_ingredient')
                ->where('recipe_id', $recipeId)
                ->get();

            foreach ($recipeIngredients as $recipeIngredient) {
                $productId = $recipeIngredient->product_id;
                $recipeQuantity = $recipeIngredient->quantity;
                $totalQuantitySold = $recipeQuantity * $quantitySold;

                if ($totalQuantitySold > 0) {
                    // Verificamos si ya existe un registro para este producto en el día
                    $existingSale = DB::table($tableName)
                        ->where('recipe_id', $recipeId)
                        ->where('product_id', $productId)
                        ->where('record', $date)
                        ->first();

                    if ($existingSale) {
                        // Si ya existe, actualizamos el registro con el nuevo valor
                        DB::table($tableName)
                            ->where('id', $existingSale->id)
                            ->update([
                                'sale' => $quantitySold,  // Reemplazamos la cantidad vendida
                                'total' => $totalQuantitySold,  // Reemplazamos el total vendido
                                'updated_at' => now(),
                            ]);
                    } else {
                        // Si no existe, insertamos un nuevo registro
                        $salesData[] = [
                            'module_id' => $module,
                            'kiosk_id' => $kiosk,
                            'recipe_id' => $recipeId,
                            'product_id' => $productId,
                            'quantity' => $recipeQuantity,
                            'sale' => $quantitySold,
                            'total' => $totalQuantitySold,
                            'record' => $date,
                            'user' => auth()->id(),
                            'observation' => '',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }
            }
        }

        // Insertar o actualizar ventas de ingredientes
        if (!empty($salesData)) {
            DB::table($tableName)->insert($salesData);
        }

        // Insertar o actualizar ventas de recetas
        if (!empty($recipeSalesData)) {
            DB::table('recipe_sales')->insert($recipeSalesData);
        }

        return response()->json([
            'icon' => 'success',
            'message' => 'Ventas registradas o actualizadas exitosamente',
            'table' =>  $tableName
        ]);
    }
}
