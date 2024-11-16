<?php

namespace App\Http\Controllers;

use App\Models\Kiosk;
use App\Models\Module;
use App\Models\Product;
use Illuminate\Http\Request;

class distributionController extends Controller
{
    public function index()
    {
        $title = 'Disitribución';
        $modules = Module::all();
        return view('distribution.index', compact('title', 'modules'));
    }

    public function store(Request $request)
    {
        foreach ($request->products as $productId) {
            $product = Product::findOrFail($productId);
            $kiosk = Kiosk::findOrFail($request->kiosk);

            $lastPosition =  $kiosk->products()->max('position');
            $newPosition = $lastPosition ? $lastPosition + 1 : 1;
            $product->kiosks()->attach($request->kiosk, [
                'status' => true,
                'position' => $newPosition,
            ]);
        }

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Producto agregado exitosamente'
        ]);
    }
}
