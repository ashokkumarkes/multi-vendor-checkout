<!DOCTYPE html>
<html lang="en">
<head>
  <title>@yield('title', 'My Shop')</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

  @php 
      $cartCount = auth()->check() 
          ? App\Models\CartModel::where('user_id', auth()->id())->count()
          : 0;
  @endphp

  <nav class="navbar navbar-expand-sm bg-dark navbar-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="{{ route('product-list') }}">Product List</a>
      @if($cartCount > 0)
        <a class="navbar-brand" href="{{route('cart_list')}}">Cart ({{ $cartCount }})</a>
      @endif
    </div>
  </nav>

  <div class="container mt-4">
    @yield('content')
  </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function() {
      $("#add-to-cart-btn").click(function(e) {
          e.preventDefault();

          let productId = $(this).data("id");
          let quantity = $("#product-qty").val();
          $.ajax({
              url: "{{ route('cart.add') }}",
              type: "POST",
              data: {
                  _token: "{{ csrf_token() }}",
                  product_id: productId,
                  quantity: quantity
              },
              success: function(response) {
                  if (response.status === "success") {
                      alert(response.message);
                  } else {
                      alert("Error: " + response.message);
                  }
                  window.location.reload(); 
              },
              error: function(xhr) {
                  // console.error(xhr);
                  alert("Without login can not add to cart. Please login first.");
              }
          });
      });
  });
</script>
</body>
</html>
