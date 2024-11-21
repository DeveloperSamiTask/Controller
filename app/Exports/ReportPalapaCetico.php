<?php

namespace App\Exports;

use App\Models\Kiosk;
use App\Models\Module;
use App\Models\OrderDetails;
use App\Models\Product;
use App\Models\TransferDetails;
use Carbon\Carbon;
use GuzzleHttp\Psr7\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\FromView;

class ReportPalapaCetico implements FromView
{
    protected $groupedProducts;
    protected $date;
    protected $nameModule;

    // Constructor para recibir parámetros
    public function __construct($groupedProducts, $date, $nameModule)
    {
        $this->groupedProducts = $groupedProducts;
        $this->date = $date;
        $this->nameModule = $nameModule;
    }

    public function view(): View
    {
        return view('reports.downloadPalapaCetico' ,
        [
            'groupedProducts' => $this->groupedProducts,
            'date' => $this->date,
            'nameModule' => $this->nameModule,
        ]);
    }
}
