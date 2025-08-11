<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CartService;

use App\Models\ProductModel;
use App\Models\CartModel;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function add(Request $request)
    {
        try {
            $cartItem = $this->cartService->addToCart(
                $request->only('product_id', 'quantity')
            );

            return response()->json([
                'status'  => 'success',
                'message' => 'Product added to cart!',
                'product_id' => $cartItem->product_model_id
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Cart add failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong while adding to cart. Please try again later.'
            ], 500);
        }
    }

    public function index()
    {
        $cartItems = $this->cartService->getCartItems();
        return view('frontend.cart_list', compact('cartItems'));
    }

}
