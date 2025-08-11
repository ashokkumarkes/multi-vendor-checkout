<?php

namespace App\Services;

use App\Models\CartModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;
use App\Models\PaymentModel;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function process($data, $cartItems, $totalAmount)
    {
        return DB::transaction(function () use ($data, $cartItems, $totalAmount) {
            // Create order
            $order = OrderModel::create([
                'user_id'      => auth()->id(),
                'firstname'    => $data['firstname'],
                'email'        => $data['email'],
                'address'      => $data['address'], 
                'city'         => $data['city'],
                'state'        => $data['state'],
                'zip'          => $data['zip'],
                'total'        => $data['total_amount'],
                'status'       => 'pending',
                'payment_method' => $data['payment_method'],
            ]);

            foreach ($cartItems as $item) {
                // Deduct product stock
                $product = ProductModel::find($item['product_id']);

                if (!$product || $product->stock < $item['quantity']) {
                    throw new \Exception("Not enough stock for {$product->name}");
                }

                $product->decrement('stock', $item['quantity']);

                // Create order item
                OrderItemModel::create([
                    'order_id'   => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                    'vendor_id'  => $item['vendor_id'],
                    'subtotal_amount' => $item['subtotal_amount'],
                ]);
            }
            // 3. Create payment record (mark as paid)
            PaymentModel::create([
                'order_id'          => $order->id,
                'total'             => $data['total_amount'],
                'payment_method'    => $data['payment_method'],
                'status'            => $data['payment_method'] === 'Online' ? 'paid' : 'pending',
                'paid_at'           => $data['payment_method'] === 'Online' ? now() : null,
                'transaction_id'    => $data['payment_method'] === 'Online' 
                                        ? strtoupper(uniqid('TXN'))
                                        : null,
                'currency'          => 'RUP',
            ]);

            // 4. Send confirmation email (optional, not implemented here)

            // Clear cart
            CartModel::where('user_id', auth()->id())->delete();
            return $order;
        });
    }
}
