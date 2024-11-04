<?php

namespace App\Http\Controllers;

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

        $tableName = 'conteo_' . $request->name;

        $module = new Module;
        $module->name = $request->name;
        $module->table = $tableName;

        // Generar el código con el id usando `str_pad` en el primer save
        $module->save();
        $module->code = str_pad($module->id, 2, '0', STR_PAD_LEFT);
        $module->save();



        // Verificar si la tabla no existe y luego crearla
        if (!Schema::hasTable($tableName)) {
            Schema::create($tableName, function (Blueprint $table) {
                $table->id();
                $table->string('item_name'); // Ejemplo de columna
                $table->integer('quantity'); // Ejemplo de columna
                $table->timestamps();
            });
        }

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Categoría agregada exitosamente'
        ]);
    }


    public function update(Request $request)
    {
        $module = Module::findOrFail($request->moduleId);

        $module->name = $request->name;

        $module->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Categoría actualizada exitosamente'
        ]);
    }

    public function destroy(Module $module)
    {
        $module->delete();
    }
}
