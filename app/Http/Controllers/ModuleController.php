<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;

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
        $module = new Module;
        $module->name = $request->name;

        // Generar el código con el id usando `str_pad` en el primer save
        $module->save();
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
}
