
@extends('layouts.app')
@section('title', 'Product List')
@section('content')
<div class="container py-5">
    <h2 class="text-center mb-4">Our Products</h2>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <!-- Product 1 -->
         @foreach ($products as $product)   
        <div class="col">
            <div class="card h-100 shadow-sm">
                <img src="https://images.unsplash.com/photo-1598618826732-fb2fdf367775?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w0NzEyNjZ8MHwxfHNlYXJjaHw1fHxzbWFydHBob25lfGVufDB8MHx8fDE3MjEzMDU4NTZ8MA&ixlib=rb-4.0.3&q=80&w=1080" class="card-img-top" alt="Product 1">
                <div class="card-body">
                    <h5 class="card-title"><p class="card-text h5 mb-0">{{$product->name}}</p></h5>
                    <p class="card-text h5 mb-0">Stocks: {{$product->stock}}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 mb-0">&#8377; {{$product->price}}</span>
                        @if($product->stock>0)
                        <a href="{{ route('product_details',['id' => $product->id])}}" class="btn btn-outline-primary">Details</a>
                        @else
                        <span class="text-danger">Out of Stock</span> 
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection