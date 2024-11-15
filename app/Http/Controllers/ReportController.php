<?php

namespace App\Http\Controllers;

use App\Exports\ReportKiosks;
use App\Models\Kardex;
use App\Models\Kiosk;
use App\Models\Module;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Product;
use App\Models\Transfer;
use App\Models\TransferDetails;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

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
        $module = Module::find($request->module);
        $products = Product::orderBy('position')->get();
        $date = Carbon::parse($request->date)->format('Y-m-d');
        $dateSubDays = Carbon::parse($request->date)->subDay()->format('Y-m-d');

        $data = [];
        if($module){
            foreach ($products as $product) {
                $kiosks = Kiosk::where('module_id', $module->id)->get();
                foreach ($kiosks as $kiosk) {
                    $stockInicial = DB::table($module->table)
                        ->where('product_id', $product->id)
                        ->where('kiosk_id', $kiosk->id)
                        ->whereDate('record', $dateSubDays)
                        ->sum('quantity');
                    $ingresoAlmacen = OrderDetails::where('product_id', $product->id)
                        ->whereHas('order', function ($query) use ($module, $date, $kiosk) {
                            $query->where('module_id', $module->id)
                                ->where('kiosk_id', $kiosk->id)
                                ->where('status', true)
                                ->whereDate('date', $date);
                        })
                        ->sum('quantity');
                    $ingresoTraslado = TransferDetails::where('product_id', $product->id)
                        ->whereHas('transfer', function ($query) use ($module, $date, $kiosk) {
                            $query->where('destination_module_id', $module->id)
                                ->where('destination_kiosk_id', $kiosk->id)
                                ->where('status', true)
                                ->whereDate('date', $date);
                        })
                        ->sum('quantity');
                    $salidaTraslado = TransferDetails::where('product_id', $product->id)
                        ->whereHas('transfer', function ($query) use ($module, $date, $kiosk) {
                            $query->where('origin_module_id', $module->id)
                                ->where('origin_kiosk_id', $kiosk->id)
                                ->where('status', true)
                                ->whereDate('date', $date);
                        })
                        ->sum('quantity');
                    $stockFinal = DB::table($module->table)
                        ->where('product_id', $product->id)
                        ->where('kiosk_id', $kiosk->id)
                        ->whereDate('record', $date)
                        ->sum('quantity');

                    $venta = ($stockInicial + ($ingresoAlmacen + $ingresoTraslado) - $salidaTraslado - $stockFinal);

                    $data[] = [
                        'kiosk_name' => $kiosk->name,
                        'product' => $product->description,
                        'stock_inicial' => floatval($stockInicial),
                        'ingreso' => floatval($ingresoAlmacen + $ingresoTraslado),
                        'salida' => floatval($salidaTraslado),
                        'stock_final' => floatval($stockFinal),
                        'venta' => floatval($venta),
                        'date' => Carbon::parse($request->date)->format('d-M-Y'),
                    ];
                }
            }
        }
        return response()->json(['data' => $data]);
    }

    public function downloadKiosks(Request $request)
    {
        $module = Module::find($request->module);
        $date = Carbon::parse($request->date)->format('Y-m-d');
        $dateSubDays = Carbon::parse($request->date)->subDay()->format('Y-m-d');

        $groupedProducts = [];
        $kiosks = [];

        if($module){
            $kiosks =  Kiosk::where('module_id', $module->id)->get();
            $groupedProducts = Product::orderBy('position')->get()
            ->mapWithKeys(function (Product $product) use ($module, $date, $dateSubDays, $kiosks) {
                $groupedKiosks = $kiosks->mapWithKeys(function (Kiosk $kiosk) use ($module, $product, $date, $dateSubDays) {
                        $stockInicial = DB::table($module->table)
                            ->where('product_id', $product->id)
                            ->where('kiosk_id', $kiosk->id)
                            ->whereDate('record', $dateSubDays)
                            ->sum('quantity');
                        $ingresoAlmacen = OrderDetails::where('product_id', $product->id)
                            ->whereHas('order', function ($query) use ($module, $date, $kiosk) {
                                $query->where('module_id', $module->id)
                                    ->where('kiosk_id', $kiosk->id)
                                    ->where('status', true)
                                    ->whereDate('date', $date);
                            })
                            ->sum('quantity');
                        $ingresoTraslado = TransferDetails::where('product_id', $product->id)
                            ->whereHas('transfer', function ($query) use ($module, $date, $kiosk) {
                                $query->where('destination_module_id', $module->id)
                                    ->where('destination_kiosk_id', $kiosk->id)
                                    ->where('status', true)
                                    ->whereDate('date', $date);
                            })
                            ->sum('quantity');
                        $salidaTraslado = TransferDetails::where('product_id', $product->id)
                            ->whereHas('transfer', function ($query) use ($module, $date, $kiosk) {
                                $query->where('origin_module_id', $module->id)
                                    ->where('origin_kiosk_id', $kiosk->id)
                                    ->where('status', true)
                                    ->whereDate('date', $date);
                            })
                            ->sum('quantity');
                        $stockFinal = DB::table($module->table)
                            ->where('product_id', $product->id)
                            ->where('kiosk_id', $kiosk->id)
                            ->whereDate('record', $date)
                            ->sum('quantity');

                        return [
                            $kiosk->id => [
                                'kiosk_name' => $kiosk->name,
                                'stockInicial' => floatval($stockInicial),
                                'ingreso' => floatval($ingresoAlmacen + $ingresoTraslado),
                                'salida' => floatval($salidaTraslado),
                                'stockFinal' => floatval($stockFinal),
                                'venta' => ($stockInicial + ($ingresoAlmacen + $ingresoTraslado) - $salidaTraslado - $stockFinal),
                            ]
                        ];
                    });
                return [
                    $product->id => [
                        'product' => $product->description,
                        'kiosks' => $groupedKiosks
                        ]
                ];
            });
        }
        return Excel::download(new ReportKiosks($groupedProducts, $date, $kiosks), 'kioskos.xlsx');
    }
}
