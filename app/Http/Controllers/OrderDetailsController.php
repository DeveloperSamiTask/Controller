<?php

namespace App\Http\Controllers;

use App\Models\Kiosk;
use App\Models\Module;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Product;
use App\Services\OrderHistoryService;
use App\Services\AllowedModuleService;
use Illuminate\Http\Request;

class OrderDetailsController extends Controller
{
    protected $historyService;
    protected $moduleService;

    public function __construct(OrderHistoryService $historyService, AllowedModuleService $moduleService)
    {
        $this->historyService = $historyService;
        $this->moduleService = $moduleService;
    }

    public function index(Order $order)
    {
        $title = "Detalle del Pedido";
        $modules = $this->moduleService->getModules();
        $order->load(['module', 'kiosk', 'details']);
        return view("orderDetails.index", compact('order', 'title', 'modules'));
    }

    public function show(Request $request)
    {
        $orderDetails = OrderDetails::show($request->order_id);
        return response()->json(['data' => $orderDetails]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'order_details_id' => 'required|exists:order_details,id',
            'quantity' => 'required|numeric|min:0.01',
            'item_observation' => 'nullable|string|max:1000',
        ]);

        $order = Order::findOrFail($request->order_id);
        $orderDetails = OrderDetails::findOrFail($request->order_details_id);

        if ((int) $order->status !== 0 || $orderDetails->order_id !== $order->id) {
            return response()->json([
                'success' => false,
                'icon' => 'warning',
                'message' => 'El pedido ya no esta en revision y no puede modificarse.',
            ], 409);
        }

        $orderDetails->quantity = $request->quantity;
        $orderDetails->observation = $request->item_observation;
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
        try {
            if ((int) $orderDetails->order->status !== 0) {
                return response()->json([
                    'success' => false,
                    'icon' => 'warning',
                    'message' => 'El pedido ya no esta en revision y no puede modificarse.',
                ], 409);
            }

            $orderDetails->delete();
            return response()->json([
                'success' => true,
                'icon' => 'success',
                'message' => 'Producto eliminado exitosamente',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'icon' => 'error',
                'message' => 'Error al eliminar el producto',
            ]);
        }
    }


    public function quantity(Request $request)
    {
        // Buscar el producto en la orden
        $orderDetails = OrderDetails::find($request->product_modal);
        $measure = $request->measure_modal;

        if (!$orderDetails) {
            return response()->json([
                'success' => false,
                'icon' => 'error',
                'message' => 'Producto no encontrado',
            ], 404);
        }

        if ((int) $orderDetails->order->status !== 0) {
            return response()->json([
                'success' => false,
                'icon' => 'warning',
                'message' => 'El pedido ya no esta en revision y no puede modificarse.',
            ], 409);
        }

        $quantityPrevious = (float) $orderDetails->quantity;
        $quantityNew = (float) $request->quantity_modal;
        $difference = round(abs($quantityNew - $quantityPrevious), 2);

        if ($quantityNew === $quantityPrevious) {
            return response()->json([
                'success' => false,
                'icon' => 'warning',
                'message' => 'No se realizaron cambios en la cantidad.',
            ], 200);
        }

        $eventType = $quantityNew > $quantityPrevious ? 'product_increased' : 'product_decreased';
        $operation = $quantityNew > $quantityPrevious ? 'Aumento' : 'Disminuci¨®n';
        $reason = "{$operation} de {$difference} {$measure} (de {$quantityPrevious} a {$quantityNew} {$measure})";

        $orderDetails->update(['quantity' => $quantityNew]);

        $this->historyService->log(
            $orderDetails->order_id,
            $orderDetails->product_id,
            $eventType,
            $quantityPrevious,
            $quantityNew,
            $reason
        );

        return response()->json([
            'success' => true,
            'icon' => 'success',
            'message' => "Producto actualizado: $reason",
        ]);
    }

    public function status(Request $request)
    {
        try {
            $order = Order::find($request->orderId);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'icon' => 'error',
                    'message' => 'Pedido no encontrado',
                ], 404);
            }

            $eventTypes = [
                1 => 'order_authorized',
                2 => 'order_received',
                3 => 'order_canceled'
            ];

            if (!isset($eventTypes[$request->status])) {
                return response()->json([
                    'success' => false,
                    'icon' => 'error',
                    'message' => 'Estado inv¨¢lido',
                ], 400);
            }

            $currentStatus = (int) $order->status;
            $newStatus = (int) $request->status;
            $allowedTransitions = [
                0 => [1, 3],
            ];

            if (!in_array($newStatus, $allowedTransitions[$currentStatus] ?? [], true)) {
                return response()->json([
                    'success' => false,
                    'icon' => 'warning',
                    'message' => 'El pedido ya no esta en revision y no puede cambiar de estado.',
                ], 409);
            }

            $order->status = $newStatus;
            $order->save();

            $this->historyService->log($order->id, null, $eventTypes[$request->status], null, null, 'Cambio de estado del pedido');

            return response()->json([
                'success' => true,
                'icon' => 'success',
                'message' => 'Estado actualizado exitosamente',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'icon' => 'error',
                'message' => 'Error al actualizar el estado: ' . $th->getMessage(),
            ], 500);
        }
    }
}
