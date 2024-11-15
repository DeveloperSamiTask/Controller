<?php

namespace App\Http\Controllers;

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
        foreach ($request->products as $product) {
            $product = Product::findOrFail($product);
            $product->kiosks()->attach($request->kiosk, [
                'status' => true
            ]);
        }

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Los productos se asiganron exitosamente'
        ]);
    }
}
