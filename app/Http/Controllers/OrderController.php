<?php

namespace App\Http\Controllers;

use App\Actions\Kardex\CreateKardex;
use App\Models\Order;
use App\Models\OrderHistory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\OrderHistoryService;

class OrderController extends Controller
{
    protected $historyService;

    public function __construct(OrderHistoryService $historyService)
    {
        $this->historyService = $historyService;
    }

    public function index()
    {
        $title = "Pedido";
        return view("order.index", compact('title'));
    }
    public function show(Request $request)
    {
        $startDate = $request->get('startDate', '2025-01-01');
        $endDate = $request->get('endDate', '2025-01-01');

        $startDate = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
        $endDate = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();

        $orders = Order::show($startDate->toDateTimeString(), $endDate->toDateTimeString());

        return response()->json([
            'data' => $orders,
            'startDate' => $startDate->toDateString(),
            'endDate' => $endDate->toDateString(),
        ]);
    }

    public function store(Request $request)
    {
        $order = Order::find($request->order_id);

        if (!$order) {
            $order = new Order();
            $order->module_id = $request->module_id;
            $order->kiosk_id = $request->kiosk_id;
            $order->status = false;
            $order->date = $request->date;
            $order->user_id = Auth::id();
            $order->save();
            $order->code = $request->kiosk_id . now()->format('Ymd') . $order->id;
            $order->save();
            $this->historyService->log($order->id, null, 'order_created', null, null, 'Nuevo pedido creado');
        }

        $orderDetail = $order->details()->where('product_id', $request->product_id)->first();

        if ($orderDetail) {
            $orderDetail->quantity += $request->quantity;
            $orderDetail->save();
        } else {
            $order->details()->create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'user_id' => 1,  // auth()->id(),
            ]);
        }

        //$orderDetails = $order->details()->where('product_id', $request->product_id)->first();
        // (new CreateKardex)->create($order->kiosk_id, $orderDetails->product_id, $orderDetails->quantity, 'INGRESO - ALMACEN');


        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Producto agregado exitosamente',
            'orderId' => $order->id,
            'orderCode' => $order->code,
            'moduleId' => $order->module_id,
            'kioskId' => $order->kiosk_id,
        ]);
    }

    public function update(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $order->status = $request->status == 'Atendido' ? true : false;
        $order->save();

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Pedido actualizado exitosamente'
        ]);
    }

    public function timeLineOrder(Request $request)
    {
        // Establecer un valor por defecto para order_id si no está presente
        $orderId = $request->order_id ?? 14;

        // Usar el valor de orderId
        $orderHistory = OrderHistory::show($orderId);

        return response()->json($orderHistory);
    }

    public function destroy($id)
    {
        //
    }
}
