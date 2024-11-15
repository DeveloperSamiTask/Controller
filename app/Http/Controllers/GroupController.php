<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\Group;
use App\Models\Line;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index()
    {
        $title = 'Grupos';
        $families = Family::get(['code', 'name']);
        $lines = Line::get(['code', 'name']);
        return view('groups.index', compact('title', 'families', 'lines'));
    }

    public function show()
    {
        $groups = Group::show();
        return response()->json(['data' => $groups]);
    }

    public function store(Request $request)
    {
        $group = new Group();
        $group->name = $request->name;
        $group->family_code = $request->family_code;
        $group->line_code = $request->line_code;

        // Generar el código con el id usando `str_pad` en el primer save
        $group->save();
        $group->code = str_pad($group->id, 4, '0', STR_PAD_LEFT);
        $group->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Grupo agregado exitosamente'
        ]);
    }

    public function update(Request $request)
    {
        $group = Group::findOrFail($request->groupId);

        $group->name = $request->name;
        $group->family_code = $request->family_code;
        $group->line_code = $request->line_code;

        $group->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Grupo actualizado exitosamente'
        ]);
    }



}
