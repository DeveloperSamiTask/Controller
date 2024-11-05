<?php

namespace App\Http\Controllers;

use App\Models\Module;
use Illuminate\Http\Request;

class distributionController extends Controller
{
    public function index()
    {
        $title = 'Disitribución';
        $modules = Module::all();
        return view('distribution.index', compact('title', 'modules'));
    }
}
