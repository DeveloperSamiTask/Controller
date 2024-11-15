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

class ReportKiosks implements FromView
{
    protected $groupedProducts;
    protected $date;
    protected $kiosks;

    // Constructor para recibir parámetros
    public function __construct($groupedProducts, $date, $kiosks)
    {
        $this->groupedProducts = $groupedProducts;
        $this->date = $date;
        $this->kiosks = $kiosks;
    }

    public function view(): View
    {
        return view('reports.downloadKiosks' ,
        [
            'groupedProducts' => $this->groupedProducts,
            'date' => $this->date,
            'kiosks' => $this->kiosks,
        ]);
    }
}
