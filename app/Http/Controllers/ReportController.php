<?php

namespace App\Http\Controllers;

use App\Models\Kardex;
use App\Models\Kiosk;
use App\Models\Module;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function kardex()
    {
        $title = 'Kardex';
        return view('reports.kardex', compact('title'));
    }

    public function showKardex()
    {
        $kardex = Kardex::show();
        return response()->json(['data' => $kardex]);
    }

    public function kiosks()
    {
        $title = 'Kioskos';
        $modules = Module::get(['id', 'name']);
        return view('reports.kiosks', compact('title', 'modules'));
    }

    public function showKiosks(Request $request)
    {
        $date = Carbon::parse($request->date)->subDay()->format('Y-m-d');
        $module = Module::find($request->module);
        $groupedProducts = Product::orderBy('position')->get()
                    ->mapWithKeys(function (Product $product) use ($module, $date) {
                        $groupedKiosks = Kiosk::where('module_id', $module->id)->get()
                                    ->mapWithKeys(function (Kiosk $kiosk) use ($module, $date, $product) {
                                        $stockInicial = DB::table($module->table)
                                            ->where('product_id', $product->id)
                                            ->where('kiosk_id', $kiosk->id)
                                            ->whereDate('record', $date)
                                            ->sum('quantity');
                                        $ingreso = OrderDetails::where('product_id', $product->id)
                                            
                                            ->sum('quantity');
                                        return [
                                            $kiosk->id => [
                                                'kiosko' => $kiosk->name,
                                                'stockInicial' => $stockInicial,
                                                'ingreso' => $ingreso,
                                            ]
                                        ];
                                    });
                        return [
                            $product->id => $groupedKiosks
                        ];
                    });

        return response()->json(['data' => $groupedProducts]);
    }

}
