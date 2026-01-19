<?php

namespace App\Http\Controllers;

use App\Exports\ReportComercial;
use App\Exports\ReportKiosks;
use App\Exports\ReportPalapaCetico;
use App\Models\Kardex;
use App\Models\Kiosk;
use App\Models\Module;
use App\Models\OrderDetails;
use App\Models\Product;
use App\Models\TransferDetails;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function kardex()
    {
        $title = 'Kardex';
        $modules = Module::get(['id', 'name']);
        return view('reports.kardex', compact('title', 'modules'));
    }

    public function showKardex(Request $request)
    {
        $kardex = Kardex::show($request->start_date, $request->end_date, $request->module, $request->kiosk, $request->product);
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
        $data = [];

        if ($module) {
            $date = Carbon::parse($request->date)->format('Y-m-d');
            $dateSubDays = Carbon::parse($request->date)->subDay()->format('Y-m-d');
            Kiosk::where('module_id', $module->id)
                ->with(['products' => function ($query) {
                    $query->wherePivot('status', 1);
                }])->each(function ($kiosk) use ($request, $module, $date, $dateSubDays, &$data) {
                    foreach ($kiosk->products as $product) {

                        $stockInicial = DB::table($module->table)
                            ->where('product_id', $product->id)
                            ->where('kiosk_id', $kiosk->id)
                            ->whereDate('record', $dateSubDays)
                            ->sum('quantity');

                        $ingresoAlmacen = OrderDetails::where('product_id', $product->id)
                            ->whereHas('order', function ($query) use ($module, $date, $kiosk) {
                                $query->where('module_id', $module->id)
                                    ->where('kiosk_id', $kiosk->id)
                                    ->where('status', 2)
                                    ->whereDate('date', $date);
                            })
                            ->sum('quantity');

                        $ingresoTraslado = TransferDetails::where('product_id', $product->id)
                            ->whereHas('transfer', function ($query) use ($module, $date, $kiosk) {
                                $query->where('destination_module_id', $module->id)
                                    ->where('destination_kiosk_id', $kiosk->id)
                                    ->where('type_movement', 1) // 🔄 solo tipo Traslado
                                    ->where('status', true)
                                    ->whereDate('date', $date);
                            })
                            ->sum('quantity');

                        $salidaTraslado = TransferDetails::where('product_id', $product->id)
                            ->whereHas('transfer', function ($query) use ($module, $date, $kiosk) {
                                $query->where('origin_module_id', $module->id)
                                    ->where('origin_kiosk_id', $kiosk->id)
                                    ->where('type_movement', 1) // 🔄 solo tipo Traslado
                                    ->where('status', true)
                                    ->whereDate('date', $date);
                            })
                            ->sum('quantity');

                        $ingresoDirecto = TransferDetails::where('product_id', $product->id)
                            ->whereHas('transfer', function ($query) use ($module, $date, $kiosk) {
                                $query->where('destination_module_id', $module->id)
                                    ->where('destination_kiosk_id', $kiosk->id)
                                    ->where('type_movement', 2)
                                    ->where('status', true)
                                    ->whereDate('date', $date);
                            })
                            ->sum('quantity');

                        $salidaDirecta = TransferDetails::where('product_id', $product->id)
                            ->whereHas('transfer', function ($query) use ($module, $date, $kiosk) {
                                $query->where('origin_module_id', $module->id)
                                    ->where('origin_kiosk_id', $kiosk->id)
                                    ->where('type_movement', 3)
                                    ->where('status', true)
                                    ->whereDate('date', $date);
                            })
                            ->sum('quantity');

                        $stockFinal = DB::table($module->table)
                            ->where('product_id', $product->id)
                            ->where('kiosk_id', $kiosk->id)
                            ->whereDate('record', $date)
                            ->sum('quantity');

                        $ingresoTotal = $ingresoAlmacen + $ingresoTraslado + $ingresoDirecto;
                        $salidaTotal = $salidaTraslado + $salidaDirecta;

                        $venta = ($stockInicial + $ingresoTotal - $salidaTotal - $stockFinal);

                        $data[] = [
                            'kiosk_name' => $kiosk->name,
                            'product' => $product->description,
                            'stock_inicial' => floatval($stockInicial),
                            'ingreso' => floatval($ingresoTotal),
                            'salida' => floatval($salidaTotal),
                            'stock_final' => floatval($stockFinal),
                            'venta' => floatval($venta),
                            'date' => Carbon::parse($request->date)->format('d-M-Y'),
                        ];
                    }
                });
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

        if ($module) {
            $kiosks =  Kiosk::where('module_id', $module->id)->with('products')->get(); // se carga los productos relaciones del kiosko
            $productIds = $kiosks->flatMap(function ($kiosk) { // solo obtenemos los ids de los productos
                return $kiosk->products->pluck('id');
            })->unique();

            $groupedProducts = Product::whereIn('id', $productIds)
                ->get()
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

    public function comercial()
    {
        $title = 'Comercial';
        return view('reports.comercial', compact('title'));
    }

    public function showComercial(Request $request)
    {
        $module = Schema::hasTable('conteo_comercial') ? DB::table('conteo_comercial')->first() : null;
        $data = [];
        if ($module) {
            $kiosks = Kiosk::where('module_id', $module->id)
                ->with(['products' => function ($query) {
                    $query->wherePivot('status', 1);
                }])->get();

            $date = Carbon::parse($request->date)->format('Y-m-d');
            $dateSubDays = Carbon::parse($request->date)->subDay()->format('Y-m-d');

            foreach ($kiosks as $kiosk) {
                foreach ($kiosk->products as $product) {
                    $stockInicial = DB::table('conteo_comercial')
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
                    // $ingresoTraslado = TransferDetails::where('product_id', $product->id)
                    //     ->whereHas('transfer', function ($query) use ($module, $date, $kiosk) {
                    //         $query->where('destination_module_id', $module->id)
                    //             ->where('destination_kiosk_id', $kiosk->id)
                    //             ->where('status', true)
                    //             ->whereDate('date', $date);
                    //     })
                    //     ->sum('quantity');
                    // $salidaTraslado = TransferDetails::where('product_id', $product->id)
                    //     ->whereHas('transfer', function ($query) use ($module, $date, $kiosk) {
                    //         $query->where('origin_module_id', $module->id)
                    //             ->where('origin_kiosk_id', $kiosk->id)
                    //             ->where('status', true)
                    //             ->whereDate('date', $date);
                    //     })
                    //     ->sum('quantity');
                    $stockFinal = DB::table('conteo_comercial')
                        ->where('product_id', $product->id)
                        ->where('kiosk_id', $kiosk->id)
                        ->whereDate('record', $date)
                        ->sum('quantity');

                    $venta = ($stockInicial + ($ingresoAlmacen) - $stockFinal);

                    $data[] = [
                        'product' => $product->description,
                        'stock_inicial' => floatval($stockInicial),
                        'ingreso' => floatval($ingresoAlmacen),
                        'stock_final' => floatval($stockFinal),
                        'venta' => floatval($venta),
                        'date' => Carbon::parse($request->date)->format('d-M-Y'),
                    ];
                }
            }
        }
        return response()->json(['data' => $data]);
    }

    public function downloadComercial(Request $request)
    {
        $module = DB::table('conteo_comercial')->first();
        $date = Carbon::parse($request->date)->format('Y-m-d');
        $dateSubDays = Carbon::parse($request->date)->subDay()->format('Y-m-d');

        $groupedProducts = [];

        if ($module) {
            $kiosk =  Kiosk::where('module_id', $module->id)->first();
            $groupedProducts = Product::get()
                ->mapWithKeys(function (Product $product) use ($module, $date, $dateSubDays, $kiosk) {
                    $stockInicial = DB::table('conteo_comercial')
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
                    // $ingresoTraslado = TransferDetails::where('product_id', $product->id)
                    //     ->whereHas('transfer', function ($query) use ($module, $date, $kiosk) {
                    //         $query->where('destination_module_id', $module->id)
                    //             ->where('destination_kiosk_id', $kiosk->id)
                    //             ->where('status', true)
                    //             ->whereDate('date', $date);
                    //     })
                    //     ->sum('quantity');
                    // $salidaTraslado = TransferDetails::where('product_id', $product->id)
                    //     ->whereHas('transfer', function ($query) use ($module, $date, $kiosk) {
                    //         $query->where('origin_module_id', $module->id)
                    //             ->where('origin_kiosk_id', $kiosk->id)
                    //             ->where('status', true)
                    //             ->whereDate('date', $date);
                    //     })
                    //     ->sum('quantity');
                    $stockFinal = DB::table('conteo_comercial')
                        ->where('product_id', $product->id)
                        ->where('kiosk_id', $kiosk->id)
                        ->whereDate('record', $date)
                        ->sum('quantity');

                    return [
                        $product->id => [
                            'product' => $product->description,
                            'stockInicial' => floatval($stockInicial),
                            'ingreso' => floatval($ingresoAlmacen),
                            // 'salida' => floatval($salidaTraslado),
                            'stockFinal' => floatval($stockFinal),
                            'venta' => ($stockInicial + ($ingresoAlmacen) - $stockFinal),
                        ]
                    ];
                });
        }
        return Excel::download(new ReportComercial($groupedProducts, $date), 'comercial.xlsx');
    }

    public function palapaCetico()
    {
        $title = 'Palapa-Cetico';
        $modules = Module::where('name', 'PALAPA')
            ->orWhere('name', 'CETICO')->get();
        return view('reports.palapa-cetico', compact('title', 'modules'));
    }

    public function showPalapaCetico(Request $request)
    {
        $module = Module::find($request->module);
        $data = [];
        if ($module) {

            $tableModule = Schema::hasTable($module->table) ? DB::table($module->table)->first() : null;
            if ($tableModule) {
                $kiosks = Kiosk::where('module_id', $module->id)
                    ->with(['products' => function ($query) {
                        $query->wherePivot('status', 1);
                    }])->get();
                $date = Carbon::parse($request->date)->format('Y-m-d');
                $dateSubDays = Carbon::parse($request->date)->subDay()->format('Y-m-d');

                foreach ($kiosks as $kiosk) {
                    foreach ($kiosks->products as $product) {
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
                        $stockFinal = DB::table($module->table)
                            ->where('product_id', $product->id)
                            ->where('kiosk_id', $kiosk->id)
                            ->whereDate('record', $date)
                            ->sum('quantity');
                        $salidaTraslado = TransferDetails::where('product_id', $product->id)
                            ->whereHas('transfer', function ($query) use ($module, $date, $kiosk) {
                                $query->where('origin_module_id', $module->id)
                                    ->where('origin_kiosk_id', $kiosk->id)
                                    ->where('status', true)
                                    ->whereDate('date', $date);
                            })
                            ->sum('quantity');

                        $venta = Schema::hasTable($module->table_recipe) ?
                            DB::table($module->table_recipe)
                            ->where('product_id', $product->id)
                            ->where('kiosk_id', $kiosk->id)
                            ->whereDate('record', $date)
                            ->sum('total') : 0;

                        $data[] = [
                            'product' => $product->description,
                            'stock_inicial' => floatval($stockInicial),
                            'ingreso' => floatval($ingresoAlmacen),
                            'stock_final' => floatval($stockFinal),
                            'salida' => floatval($salidaTraslado),
                            'venta' => floatval($venta),
                            'date' => Carbon::parse($request->date)->format('d-M-Y'),
                            'nameModule' => $module ? $module->name : null,
                        ];
                    }
                }
            }
            return response()->json(['data' => $data]);
        }
        return response()->json(['data' => $data]);
    }

    public function downloadPalapaCetico(Request $request)
    {
        $module = Module::find($request->module);
        $nameModule = $module->name;
        $tableModule = Schema::hasTable($module->table) ? DB::table($module->table)->first() : null;
        $date = Carbon::parse($request->date)->format('Y-m-d');
        $dateSubDays = Carbon::parse($request->date)->subDay()->format('Y-m-d');

        $groupedProducts = [];

        if ($tableModule) {
            $kiosk =  Kiosk::where('module_id', $module->id)->first();
            $groupedProducts = Product::get()
                ->mapWithKeys(function (Product $product) use ($module, $date, $dateSubDays, $kiosk) {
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
                    $stockFinal = DB::table($module->table)
                        ->where('product_id', $product->id)
                        ->where('kiosk_id', $kiosk->id)
                        ->whereDate('record', $date)
                        ->sum('quantity');
                    $salidaTraslado = TransferDetails::where('product_id', $product->id)
                        ->whereHas('transfer', function ($query) use ($module, $date, $kiosk) {
                            $query->where('origin_module_id', $module->id)
                                ->where('origin_kiosk_id', $kiosk->id)
                                ->where('status', true)
                                ->whereDate('date', $date);
                        })
                        ->sum('quantity');

                    $venta = Schema::hasTable($module->table_recipe) ?
                        DB::table($module->table_recipe)
                        ->where('product_id', $product->id)
                        ->where('kiosk_id', $kiosk->id)
                        ->whereDate('record', $date)
                        ->sum('total') : 0;

                    return [
                        $product->id => [
                            'product' => $product->description,
                            'stockInicial' => floatval($stockInicial),
                            'ingreso' => floatval($ingresoAlmacen),
                            'stockFinal' => floatval($stockFinal),
                            'salida' => floatval($salidaTraslado),
                            'venta' => floatval($venta),
                        ]
                    ];
                });
        }
        return Excel::download(new ReportPalapaCetico($groupedProducts, $date, $nameModule), 'palapa-cetico.xlsx');
    }

    public function transfers()
    {
        $title = 'Transferencias';
        $modules = Module::get(['id', 'name']);
        return view('reports.transfers', compact('title', 'modules'));
    }

    public function showTransfers(Request $request)
    {
        $transfers = TransferDetails::showTransferReport(
            $request->start_date,
            $request->end_date,
            $request->module,
            $request->kiosk
        );

        return response()->json(['data' => $transfers]);
    }
}
