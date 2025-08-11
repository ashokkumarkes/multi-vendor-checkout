<?php

namespace App\Services;

use App\Models\OrderModel as Order;

class OrderService
{
    public function getFilteredOrders($filters = [])
    {
        $query = Order::with(['items.product', 'payment']);
        if (auth()->user()->user_type === 'seller') {
            $vendorId = auth()->id();
            $query->whereHas('items.product', function ($q) use ($vendorId) {
                $q->where('vendor_id', $vendorId);
            });
        }elseif (auth()->user()->user_type === 'customer') {
            $query->where('user_id', $user->id);
        }
        if (!empty($filters['vendor_id'])) {
            $query->whereHas('items.product', function ($q) use ($filters) {
                $q->where('vendor_id', $filters['vendor_id']);
            });
        }

        if (!empty($filters['customer_id'])) {
            $query->where('user_id', $filters['customer_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->get();
    }
}
