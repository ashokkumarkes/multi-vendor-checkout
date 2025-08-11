<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrderModel as Order;
use Inertia\Inertia;
use App\Services\OrderService;
class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index_old()
    {
        $orders = Order::all();
        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders
        ]);
    }

    public function index(Request $request, OrderService $orderService)
    {
        $filters = [
            'vendor_id'   => $request->vendor_id,
            'customer_id' => $request->customer_id,
            'status'      => $request->status,
        ];

        $orders = $orderService->getFilteredOrders($filters);

        return Inertia::render('Admin/Orders/Index', [
            'orders'  => $orders,
            'filters' => $filters
        ]);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order = Order::with(['items.product', 'payment'])->findOrFail($id);
        return Inertia::render('Admin/Orders/Show', [
            'order' => $order
        ]);
    }
}
