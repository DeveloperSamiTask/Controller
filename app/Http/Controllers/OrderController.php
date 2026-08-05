<?php

namespace App\Http\Controllers;

use App\Actions\Kardex\CreateKardex;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\OrderHistory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\OrderHistoryService;
use Illuminate\Support\Facades\Storage;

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

        $rules = [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0.01',
            'item_observation' => 'nullable|string|max:1000',
        ];

        if (!$order) {
            $rules = array_merge($rules, [
                'module_id' => 'required|exists:modules,id',
                'kiosk_id' => 'required|exists:kiosks,id',
                'fulfillment_type' => 'required|in:purchase,dispatch',
                'required_date' => 'required|date',
                'observation' => 'nullable|string|max:2000',
            ]);
        }

        $request->validate($rules);

        if ($order && (int) $order->status !== 0) {
            return response()->json([
                'success' => false,
                'icon' => 'warning',
                'message' => 'El pedido ya no esta en revision y no puede modificarse.',
            ], 409);
        }

        if (!$order) {
            $order = new Order();
            $order->module_id = $request->module_id;
            $order->kiosk_id = $request->kiosk_id;
            $order->status = false;
            $order->user_id = Auth::id();
            $order->observation = $request->observation;
            $order->fulfillment_type = $request->fulfillment_type;
            $order->required_date = $request->required_date;
            $order->save();
            $order->code = $request->kiosk_id . now()->format('Ymd') . $order->id;
            $order->save();
            $this->historyService->log($order->id, null, 'order_created', null, null, 'Nuevo pedido creado');
        }

        $orderDetail = $order->details()->where('product_id', $request->product_id)->first();

        if ($orderDetail) {
            $orderDetail->quantity += $request->quantity;
            if ($request->filled('item_observation')) {
                $orderDetail->observation = $request->item_observation;
            }
            $orderDetail->save();
        } else {
            $order->details()->create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'observation' => $request->item_observation,
                'user_id' => Auth::id(),  // auth()->id(),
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

        if ((int) $order->status !== 0) {
            return response()->json([
                'success' => false,
                'icon' => 'warning',
                'message' => 'El pedido ya no esta en revision y no puede modificarse.',
            ], 409);
        }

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

    public function signature(Request $request, CreateKardex $kardexService)
    {
        try {
            $request->validate([
                'record_id' => 'required|numeric',
                'signature' => 'required|image|max:2048',
            ]);

            $recordId = $request->input('record_id');
            $order = Order::findOrFail($recordId);

            if ((int) $order->status !== 1) {
                return response()->json([
                    'icon' => 'warning',
                    'message' => 'Solo los pedidos pendientes pueden marcarse como atendidos.',
                ], 409);
            }

            $file = $request->file('signature');
            $extension = $file->getClientOriginalExtension();
            $fileName = $recordId . '.' . $extension;

            // Guarda la imagen en storage/app/public/orders
            $path = $file->storeAs('public/orders', $fileName);

            // Actualiza la orden
            $order->img_authorization = $fileName;
            $order->status = 2;
            $order->date = now(); // Actualiza la fecha al momento de recibir el pedido
            $order->save();

            // REGISTRO EN KARDEX POR CADA PRODUCTO
            $orderDetails = OrderDetails::where('order_id', $order->id)->get();
            foreach ($orderDetails as $detail) {
                $kioskId = $order->kiosk_id;
                $productId = $detail->product_id;
                $quantity = $detail->quantity;
                $concept = 'INGRESO - ALMACEN';
                $code = $order->code;

                $kardexService->create($kioskId, $productId, $quantity, $concept, $code, null, $order->date);
            }

            $this->historyService->log($recordId, null, 'order_received', null, null, 'Pedido Finalizado');


            return response()->json([
                'icon' => 'success',
                'message' => 'Firma subida correctamente',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'icon' => 'error',
                'message' => 'Error al subir la firma: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        //
    }
}
