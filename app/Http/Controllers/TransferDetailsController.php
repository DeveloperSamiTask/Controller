<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Transfer;
use App\Models\TransferDetails;
use App\Services\AllowedModuleService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransferDetailsController extends Controller
{
    protected $moduleService;

    public function __construct(AllowedModuleService $moduleService)
    {
        $this->moduleService = $moduleService;
    }

    public function index(Transfer $transfer)
    {
        $title = 'Transferencia';
        $date = Carbon::parse($transfer->date)->format('d-M-Y');
        $transfer->load('originKiosk', 'destinationKiosk');
        return view('transferDetails.index', compact('transfer', 'date', 'title'));
    }

    public function create()
    {
        $title = 'Transferencia';
        $modules = Module::get(['id', 'name']);
        return view('transferDetails.create', compact('title', 'modules'));
    }

    public function formTransfer(Request $request)
    {
        $title = 'Formulario de Transferencia';
        $modules = $this->moduleService->getModules();
        return view('transferDetails.form', compact('title', 'modules'));
    }

    public function show(Request $request)
    {
        $transferDetails = TransferDetails::show($request->transfer_id);
        return response()->json(['data' => $transferDetails]);
    }

    public function edit(TransferDetails $transferDetails)
    {
        //
    }

    public function update(Request $request, TransferDetails $transferDetails)
    {
        //
    }

    public function destroy(TransferDetails $transferDetails)
    {
        //
    }
}
