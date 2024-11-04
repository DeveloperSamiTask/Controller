<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\Group;
use App\Models\Line;
use Illuminate\Http\Request;

class LineController extends Controller
{

    public function index()
    {
        $title = 'Lineas';
        $families = Family::get(['code', 'name']);
        return view('lines.index', compact('title', 'families'));
    }

    public function show()
    {
        $lines = Line::show();
        return response()->json(['data' => $lines]);
    }

    public function store(Request $request)
    {
        $line = new Line();
        $line->family_code = $request->family_code;
        $line->name = $request->name;

        // Generar el código con el id usando `str_pad` en el primer save
        $line->save();
        $line->code = str_pad($line->id, 3, '0', STR_PAD_LEFT);
        $line->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Linea agregada exitosamente'
        ]);
    }

    public function update(Request $request)
    {
        $line = Line::findOrFail($request->lineId);

        $line->name = $request->name;
        $line->family_code = $request->family_code;
        $line->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Linea actualizada exitosamente'
        ]);
    }

    public function selectLine(Request $request)
    {
        $lineCode = $request->input('line_code');
        $groups = Group::sltcline($lineCode);
        return response()->json($groups);
    }
}
