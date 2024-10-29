<?php

namespace App\Http\Controllers;

use App\Models\Kiosk;
use Illuminate\Http\Request;

class KioskController extends Controller
{
    public function index()
    {
        $title = 'Kioskos';
        return view('kiosks.index', compact('title'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Kiosk $kiosk)
    {
        //
    }

    public function edit(Kiosk $kiosk)
    {
        //
    }

    public function update(Request $request, Kiosk $kiosk)
    {
        //
    }

    public function destroy(Kiosk $kiosk)
    {
        //
    }
}
