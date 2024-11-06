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

        // Generar el nombre de la tabla basado en el nombre del módulo
        $tableName = 'conteo_' . $normalizedName;

        // Verificar si la tabla no existe y luego crearla
        if (!Schema::hasTable($tableName)) {
            Schema::create($tableName, function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('module_id');
                $table->unsignedBigInteger('kiosk_id');
                $table->unsignedBigInteger('product_id'); // Ejemplo de columna
                $table->decimal('quantity', 8, 2);
                $table->date('record');
                $table->integer('user')->nullable();
                $table->text('observation')->default('');

                $table->timestamps();
            });
        }

        // Crear el módulo
        $module = new Module;
        $module->name = $request->name;
        $module->table = $tableName;

        // Guardar el módulo para obtener el ID
        $module->save();

        // Generar el código con el ID usando `str_pad`
        $module->code = str_pad($module->id, 2, '0', STR_PAD_LEFT);
        $module->save();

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

    public function select(Request $request)
    {
        $moduleId = $request->input('module_id');
        $kiosks = Kiosk::slctKiosk($moduleId);
        return response()->json($kiosks);
    }
}
