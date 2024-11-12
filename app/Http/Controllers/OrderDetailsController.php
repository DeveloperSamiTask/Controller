<?php

namespace App\Http\Controllers;

use App\Models\Kiosk;
use App\Models\Module;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderDetailsController extends Controller
{
    public function index(Order $order)
    {
        $title = "Detalle del Pedido";
        $modules = Module::get(['id', 'name']);
        $order->load(['module', 'kiosk', 'details']);
        return view("orderDetails.index", compact('order', 'title', 'modules'));
    }

    public function show(Request $request)
    {
        $orderDetails = OrderDetails::show($request->order_id);
        return response()->json(['data' => $orderDetails]);
    }

    public function store(Request $request)
    {
        //
    }

    public function update(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $orderDetails = OrderDetails::findOrFail($request->order_details_id);
        $orderDetails->quantity = $request->quantity;
        $orderDetails->save();

        
        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => 'Producto actualizado exitosamente',
            'orderId' => $order->id,
            'orderCode' => $order->code,
        ]);

    }

    public function destroy(OrderDetails $orderDetails)
    {
        $orderDetails->delete();
    }
}
