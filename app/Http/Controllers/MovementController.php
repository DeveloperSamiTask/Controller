<?php

namespace App\Http\Controllers;

use App\Models\Kiosk;
use App\Models\Movements;
use App\Models\UnitMeasurement;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SebastianBergmann\CodeCoverage\Report\Xml\Unit;

class MovementController extends Controller
{
    public function index()
    {
        $title = 'Movimientos';

        return view('movements.index', compact('title'));
    }

    public function new()
    {
        $title = 'Nuevo Movimiento';
        $session_kiosks_string = auth()->user()->kiosks_allowed;
        $session_kiosks = explode(',', $session_kiosks_string);

        $kiosks = Kiosk::whereIn('id', $session_kiosks)->with('module')->get();
        $extents = UnitMeasurement::all();
        return view('movements.new', compact('title', 'kiosks', 'extents'));
    }

    public function show(Request $request)
    {

        $startDate = Carbon::parse($request->get('startDate', '2025-01-01'))->startOfDay();
        $endDate = Carbon::parse($request->get('endDate', '2025-01-02'))->endOfDay();

        $data = Movements::list($startDate, $endDate);

        return response()->json(['data' => $data, 'startDate' => $startDate, 'endDate' => $endDate]);
    }
}
