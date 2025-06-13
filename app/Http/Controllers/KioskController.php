<?php

namespace App\Http\Controllers;

use App\Models\Kiosk;
use App\Models\Module;
use App\Models\Product;
use Illuminate\Http\Request;

class KioskController extends Controller
{
    public function index()
    {
        $title = 'Kioskos';
        $modules = Module::get(['id', 'name']);
        return view('kiosks.index', compact('title', 'modules'));
    }

    public function show()
    {
        $kiosks = Kiosk::show();
        return response()->json(['data' => $kiosks]);
    }

    public function store(Request $request)
    {
        $kiosk = new Kiosk;
        $kiosk->module_id = $request->module_id;
        $kiosk->name = $request->name;
        $kiosk->description = $request->description;
        $kiosk->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Categoría agregada exitosamente'
        ]);
    }

    public function update(Request $request)
    {
        $kiosk = Kiosk::findOrFail($request->kioskId);
        $kiosk->module_id = $request->module_id;
        $kiosk->name = $request->name;
        $kiosk->description = $request->description;
        $kiosk->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Categoría actualizada exitosamente'
        ]);
    }

    public function destroy(Kiosk $kiosk)
    {
        $kiosk->delete();
    }

    public function select(Request $request)
    {
        $kiosk = Kiosk::findOrFail($request->input('kiosk_id'));
        $selectProducts = Product::with('measure')->whereDoesntHave('kiosks', function($query) use ($kiosk) {
            $query->where('kiosk_id', $kiosk->id);
        })->get(['id', 'description']);
        $products = $kiosk->products;
        $data = [];

        foreach ($products as $row) {
            $data[] = [
                'id' => $row->id,
                'position' => $row->pivot->position,
                'product' => $row->description,
                'measure' => $row->measure->name,
                'status' => $row->pivot->status,
            ];
        }


        return response()->json(['data' => $data, 'selectProducts' => $selectProducts]);
    }
}
