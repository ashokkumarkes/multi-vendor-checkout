<?php

namespace App\Services;

use App\Models\CartModel;
use App\Models\ProductModel;
use Illuminate\Support\Facades\DB;

class CartService
{
    public function addToCart(array $data)
    {
        return CartModel::updateOrCreate(
            [
                'user_id'          => auth()->id(),
                'product_model_id' => $data['product_id']
            ],
            [
                'quantity' => $data['quantity']
            ]
        );
    }

    public function getCartItems()
    {
        return CartModel::with('product.vendor')
            ->where('user_id', auth()->id())
            ->get();
    }
}
