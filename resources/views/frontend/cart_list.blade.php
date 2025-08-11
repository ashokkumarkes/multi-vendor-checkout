@extends('layouts.app')
@section('title', 'Cart List')
@section('content')
<div class="container py-5">
    <h2 class="text-center mb-4">Cart List</h2>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">           
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Sr.No</th>
                <th>Product Name</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Vendor</th>
                <th>Subtotal</th>
            </tr>
            </thead>
            <tbody>
                @foreach ($cartItems as $key => $item)  
                    <tr>
                        <td>{{$key+1}}</td>
                        <td>{{$item->product->name}}</td>
                        <td>{{$item->quantity}}</td>
                        <td>{{$item->product->price}}</td>
                        <td>{{$item->product->vendor->name}}</td>
                        <td>{{$item->quantity * $item->product->price}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="">
        <a href="{{ route('checkout') }}" class="btn btn-primary">Checkout</a>
    </div>
</div>
@endsection
