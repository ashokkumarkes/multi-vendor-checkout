<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<style>
body {
  font-family: Arial;
  font-size: 17px;
  padding: 8px;
}

* {
  box-sizing: border-box;
}

.row {
  display: -ms-flexbox; /* IE10 */
  display: flex;
  -ms-flex-wrap: wrap; /* IE10 */
  flex-wrap: wrap;
  margin: 0 -16px;
}

.col-25 {
  -ms-flex: 25%; /* IE10 */
  flex: 25%;
}

.col-50 {
  -ms-flex: 50%; /* IE10 */
  flex: 50%;
}

.col-75 {
  -ms-flex: 75%; /* IE10 */
  flex: 75%;
}

.col-25,
.col-50,
.col-75 {
  padding: 0 16px;
}

.container {
  background-color: #f2f2f2;
  padding: 5px 20px 15px 20px;
  border: 1px solid lightgrey;
  border-radius: 3px;
}

input[type=text] {
  width: 100%;
  margin-bottom: 20px;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 3px;
}

label {
  margin-bottom: 10px;
  display: block;
}

.icon-container {
  margin-bottom: 20px;
  padding: 7px 0;
  font-size: 24px;
}

.btn {
  background-color: #04AA6D;
  color: white;
  padding: 12px;
  margin: 10px 0;
  border: none;
  width: 100%;
  border-radius: 3px;
  cursor: pointer;
  font-size: 17px;
}

.btn:hover {
  background-color: #45a049;
}

a {
  color: #2196F3;
}

hr {
  border: 1px solid lightgrey;
}

span.price {
  float: right;
  color: grey;
}

/* Responsive layout - when the screen is less than 800px wide, make the two columns stack on top of each other instead of next to each other (also change the direction - make the "cart" column go on top) */
@media (max-width: 800px) {
  .row {
    flex-direction: column-reverse;
  }
  .col-25 {
    margin-bottom: 20px;
  }
}
.alert {
    padding: 12px 20px;
    border-radius: 5px;
    margin-bottom: 15px;
    font-size: 16px;
    font-weight: 500;
}

.alert-danger {
    background-color: #f8d7da; /* light red background */
    color: #842029;           /* dark red text */
    border: 1px solid #f5c2c7; /* red border */
}
.alert-success {
    background-color: #d1e7dd; /* light green background */
    color: #0f5132;           /* dark green text */
    border: 1px solid #badbcc; /* green border */
}
</style>
</head>
<body>

@if(session('message'))
    <h6 class="alert alert-success">
        {{ session('message') }}
    </h6>
@endif
@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@php 
   $cartCount = App\Models\CartModel::where('user_id', auth()->id())->count();
@endphp
<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('product-list')}}">Product List</a>
    @if($cartCount)
      <a class="navbar-brand" href="{{ route('cart_list') }}">Cart ({{ $cartCount }})</a>
    @endif
  </div>
</nav>
<div class="row">
  <div class="col-75">
    <div class="container">
      <form action="{{ route('checkout_process') }}" method="POST">
        @csrf
        <div class="row">
          <div class="col-50">
            <h3>Billing Address</h3>
            <label for="fname"> Full Name</label>
            <input type="text" id="fname" name="firstname" value="{{old('firstname')}}" placeholder="John M. Doe">
            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="{{old('email')}}" placeholder="john@example.com">
            <label for="adr">Address</label>
            <input type="text" id="adr" name="address" value="{{old('address')}}" placeholder="542 W. 15th Street">
            <label for="city">City</label>
            <input type="text" id="city" name="city" value="{{old('city')}}" placeholder="New York">

            <div class="row">
              <div class="col-50">
                <label for="state">State</label>
                <input type="text" id="state" name="state" value="{{old('state')}}" placeholder="NY">
              </div>
              <div class="col-50">
                <label for="zip">Zip</label>
                <input type="text" id="zip" name="zip" value="{{old('zip')}}" placeholder="10001">
              </div>
            </div>
          </div>
        </div>
    </div>
  </div>
  <div class="col-25">
    <div class="container">
      <h4>Cart <span class="price" style="color:black"><i class="fa fa-shopping-cart"></i> <b>{{$cartCount}}</b></span></h4>
        @php
            $total = 0;
        @endphp  
      @foreach ($cartItems as $key => $item)
            @php
                $subTotal = $item->quantity * $item->product->price;
                $total += $subTotal;
            @endphp
            <input type="hidden" name="total_amount" value="{{ $total }}">
            <p><a href="#">{{$item->product->name}}</a> <span class="price">&#8377; {{ number_format($subTotal, 2) }}</span></p>  
        @endforeach
      <hr>
      <p>Total <span class="price" style="color:black"><b>&#8377; {{ number_format($total, 2) }}</b></span></p>
    </div>
    <br/>
    <div class="container">
        <h4>Payment <span class="price" style="color:black"></span></h4>
        <p>
            <label>
                <input type="radio" name="payment_method" value="Cash"> Cash
            </label>
        </p>
        <p>
            <label>
                <input type="radio" name="payment_method" value="Online"> Online
            </label>
        </p>
    </div>
    <input type="submit" value="Continue to checkout" class="btn">
    </form>
  </div>
</div>
</body>
</html>
