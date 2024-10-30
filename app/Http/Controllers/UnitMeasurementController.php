<?php

namespace App\Http\Controllers;

use App\Models\UnitMeasurement;
use Illuminate\Http\Request;

class UnitMeasurementController extends Controller
{
    public function index()
    {
        $title = 'Medidas';
        return view('measures.index', compact('title'));
    }

    public function show()
    {
        $measures = UnitMeasurement::show();
        return response()->json(['data' => $measures]);
    }

    public function store(Request $request)
    {

        $measure = new UnitMeasurement();
        $measure->name = $request->name;
        $measure->code = $request->code;

        $measure->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Medida agregada exitosamente'
        ]);
    }

    public function update(Request $request)
    {
        $measure = UnitMeasurement::findOrFail($request->measureId);

        $measure->name = $request->name;
        $measure->code = $request->code;

        $measure->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Medida actualizada exitosamente'
        ]);
    }
}
