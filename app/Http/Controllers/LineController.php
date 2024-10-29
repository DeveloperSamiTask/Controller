<?php

namespace App\Http\Controllers;

use App\Models\Line;
use Illuminate\Http\Request;

class LineController extends Controller
{
    public function index()
    {
        $title = 'Lineas';
        return view('lines.index', compact('title'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Line $line)
    {
        //
    }

    public function edit(Line $line)
    {
        //
    }

    public function update(Request $request, Line $line)
    {
        //
    }

    public function destroy(Line $line)
    {
        //
    }
}
