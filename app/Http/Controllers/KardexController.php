<?php

namespace App\Http\Controllers;

use App\Models\Kardex;
use Illuminate\Http\Request;

class KardexController extends Controller
{
    public function index()
    {
        $title = 'Reporte';
        return view('kardexes.index', compact('title'));
    }

    public function show()
    {
        $kardex = Kardex::show();
        return response()->json(['data' => $kardex]);
    }

}
