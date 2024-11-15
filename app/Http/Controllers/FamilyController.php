<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\Line;
use Illuminate\Http\Request;

class FamilyController extends Controller
{

    public function index()
    {
        $title = 'Familias';
        return view('families.index', compact('title'));
    }

    public function show()
    {
        $families = Family::show();
        return response()->json(['data' => $families]);
    }

    public function store(Request $request)
    {
        $family = new Family();
        $family->name = $request->name;
        $family->description = $request->description;

        // Generar el código con el id usando `str_pad` en el primer save
        $family->save();
        $family->code = str_pad($family->id, 2, '0', STR_PAD_LEFT);
        $family->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Familia agregada exitosamente'
        ]);
    }

    public function update(Request $request)
    {
        $family = Family::findOrFail($request->familyId);

        $family->name = $request->name;
        $family->description = $request->description;

        $family->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Familia actualizada exitosamente'
        ]);
    }
    public function selectFamily(Request $request)
    {
        $lineId = $request->input('family_code');

        $lines = Line::sltcfamily($lineId);

        return response()->json($lines);
    }
}
