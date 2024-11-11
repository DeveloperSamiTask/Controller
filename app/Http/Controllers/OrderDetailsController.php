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
        $order = $order->load('details');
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
        $orderDetails = OrderDetails::findOrFail($request->ordetDetailsId);
        $orderDetails->product_id = $request->product_id;
        $orderDetails->quantity = $request->quantity;
        $orderDetails->save();
    }

    public function destroy(OrderDetails $orderDetails)
    {
        $orderDetails->delete();
    }
}
