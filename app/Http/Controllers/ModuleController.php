<?php

namespace App\Http\Controllers;

use App\Models\Kiosk;
use App\Models\Module;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ModuleController extends Controller
{
    public function index()
    {
        $title = 'Modulos';
        return view('modules.index', compact('title'));
    }

    public function show()
    {
        $modules = Module::show();
        return response()->json(['data' => $modules]);
    }

    public function store(Request $request)
    {
        $normalizedName = strtolower(preg_replace('/[^a-zA-Z0-9]/', '_', $request->name));
        $tableName = 'conteo_' . $normalizedName;
        $tableNameRecipe = 'recipe_' . $normalizedName;
        $tableNameController = 'controller_' . $normalizedName;

        if (!Schema::hasTable($tableName)) {
            Schema::create($tableName, function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('module_id');
                $table->unsignedBigInteger('kiosk_id');
                $table->unsignedBigInteger('product_id');
                $table->decimal('quantity', 8, 2);
                $table->date('record');
                $table->integer('user')->nullable();
                $table->text('observation');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable($tableNameRecipe)) {
            Schema::create($tableNameRecipe, function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('module_id');
                $table->unsignedBigInteger('kiosk_id');
                $table->unsignedBigInteger('recipe_id');
                $table->unsignedBigInteger('product_id');
                $table->decimal('quantity', 8, 2);
                $table->decimal('sale', 8, 2);
                $table->decimal('total', 8, 2);
                $table->date('record');
                $table->integer('user')->nullable();
                $table->text('observation');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable($tableNameController)) {
            Schema::create($tableNameController, function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('module_id');
                $table->unsignedBigInteger('kiosk_id');
                $table->unsignedBigInteger('recipe_id');
                $table->unsignedBigInteger('product_id');
                $table->decimal('quantity', 8, 2);
                $table->decimal('sale', 8, 2);
                $table->decimal('total', 8, 2);
                $table->date('record');
                $table->integer('user')->nullable();
                $table->text('observation');
                $table->timestamps();
            });
        }

        $module = new Module;
        $module->name = $request->name;
        $module->table = $tableName;
        $module->table_recipe = $tableNameRecipe;
        $module->table_controller_count = $tableNameController;

        // Guardar el módulo para obtener el ID
        $module->save();

        // Generar el código con el ID usando `str_pad`
        $module->code = str_pad($module->id, 2, '0', STR_PAD_LEFT);
        $module->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Modulo agregada exitosamente'
        ]);
    }

    public function update(Request $request)
    {
        $module = Module::findOrFail($request->moduleId);

        $module->name = $request->name;

        $module->save();

        $normalizedName = strtolower(preg_replace('/[^a-zA-Z0-9]/', '_', $request->name));
        $tableNameRecipe = 'recipe_' . $normalizedName;
        $tableNameController = 'controller_' . $normalizedName;
        if (!Schema::hasTable($tableNameRecipe)) {
            Schema::create($tableNameRecipe, function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('module_id');
                $table->unsignedBigInteger('kiosk_id');
                $table->unsignedBigInteger('recipe_id');
                $table->unsignedBigInteger('product_id');
                $table->decimal('quantity', 8, 2);
                $table->decimal('sale', 8, 2);
                $table->decimal('total', 8, 2);
                $table->date('record');
                $table->integer('user')->nullable();
                $table->text('observation');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable($tableNameController)) {
            Schema::create($tableNameController, function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('module_id');
                $table->unsignedBigInteger('kiosk_id');
                $table->unsignedBigInteger('recipe_id');
                $table->unsignedBigInteger('product_id');
                $table->decimal('quantity', 8, 2);
                $table->decimal('sale', 8, 2);
                $table->decimal('total', 8, 2);
                $table->date('record');
                $table->integer('user')->nullable();
                $table->text('observation');
                $table->timestamps();
            });
        }

        $module->table_controller_count = $tableNameController;
        $module->save();


        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Modulo actualizada exitosamente'
        ]);
    }

    public function destroy(Module $module)
    {
        $module->delete();
    }

    public function select(Request $request)
    {
        $moduleId = $request->input('module_id');
        $allowedKiosks = explode(',', auth()->user()->kiosks_allowed);

        $kiosks = Kiosk::slctKiosk($moduleId, $allowedKiosks);

        return response()->json($kiosks);
    }
}
