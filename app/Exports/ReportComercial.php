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

class ReportComercial implements FromView
{
    protected $groupedProducts;
    protected $date;

    // Constructor para recibir parámetros
    public function __construct($groupedProducts, $date)
    {
        $this->groupedProducts = $groupedProducts;
        $this->date = $date;
    }

    public function view(): View
    {
        return view('reports.downloadComercial' ,
        [
            'groupedProducts' => $this->groupedProducts,
            'date' => $this->date,
        ]);
    }
}
