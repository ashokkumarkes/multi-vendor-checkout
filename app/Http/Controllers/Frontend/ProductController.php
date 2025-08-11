<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductModel;

class ProductController extends Controller
{
    public function index(){
        $products = ProductModel::limit(5)->get();
        return view('frontend.product_list',compact('products'));
    }
    public function productDetails(Request $request){
        $product = ProductModel::find($request->id);
        if(!$product){
            return redirect()->route('product-list')->with('error', 'Product not found');
        }
        return view('frontend.product_details',compact('product'));
    }
}
