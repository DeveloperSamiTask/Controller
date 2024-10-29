<?php

namespace App\Http\Controllers;

use App\Models\Family;
use Illuminate\Http\Request;

class FamilyController extends Controller
{
    public function index()
    {
        $title = 'Familias';
        return view('families.index', compact('title'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Family $family)
    {
        //
    }

    public function edit(Family $family)
    {
        //
    }

    public function update(Request $request, Family $family)
    {
        //
    }

    public function destroy(Family $family)
    {
        //
    }
}
