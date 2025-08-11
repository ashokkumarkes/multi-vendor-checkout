<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\CartModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Services\CheckoutService;
class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = CartModel::with('product.vendor')->where('user_id', auth()->id())->get();
        $cartCount = CartModel::where('user_id', auth()->id())->count();
        return view('frontend.checkout', compact('cartItems','cartCount'));
    }

    public function processCheckout(Request $request, CheckoutService $checkoutService)
    {
        $data = $request->all();
        $request->validate([
            'firstname' => 'required|string|max:50',
            'email'     => 'required|email|max:100',
            'address'   => 'required|string|max:255',
            'city'      => 'required|string|max:50',
            'state'     => 'required|string|max:50',
            'zip'       => 'required|numeric|digits_between:4,10',
            'payment_method' => 'required',
        ], [
            'firstname.required' => 'First name is required.',
            'email.required'     => 'Email is required.',
            'email.email'        => 'Please enter a valid email address.',
            'address.required'   => 'Address is required.',
            'city.required'      => 'City is required.',
            'state.required'     => 'State is required.',
            'zip.required'       => 'ZIP code is required.',
            'zip.numeric'        => 'ZIP code must be a number.',
            'zip.digits_between' => 'ZIP code must be between 4 and 10 digits.',
            'payment_method.required' => 'Please select payment method is required.',
        ]);

        $cartItems = CartModel::where('user_id', auth()->id())
            ->with('product')
            ->get()
            ->map(function ($item) {
                return [
                    'product_id' => $item->product_model_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->product->price,
                    'vendor_id'  => $item->product->vendor_id,
                    'subtotal_amount' => $item->quantity * $item->product->price,
                ];
            })
            ->toArray();

        if (empty($cartItems)) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }

        try {
            $checkoutService->process($data, $cartItems, $request->total_amount);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('message', 'Checkout processed successfully!');
    }     
}
