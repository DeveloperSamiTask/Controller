<?php

namespace App\Services;

use App\Models\OrderHistory;
use Illuminate\Support\Facades\Auth;

class OrderHistoryService
{
    public function log($orderId, $productId = null, $eventType, $previousQuantity = null, $newQuantity = null, $reason = null)
    {
        OrderHistory::create([
            'order_id' => $orderId,
            'product_id' => $productId,
            'event_type' => $eventType,
            'previous_quantity' => $previousQuantity,
            'new_quantity' => $newQuantity,
            'approved_by' => Auth::id(),
            'reason' => $reason
        ]);
    }
}
