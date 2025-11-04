<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <link rel="stylesheet" href="{{ asset('css/product-style.css') }}">
</head>
<body>

<header>
    <h1>Product Details</h1>
    <a href="{{ route('products.index') }}" class="btn view">← Back to List</a>
</header>

<div class="container">
    <div class="details-box">
        <p><strong>Name:</strong> {{ $product->name }}</p>
        <p><strong>Description:</strong> {{ $product->description }}</p>
        <p><strong>Price:</strong> ₱{{ $product->price }}</p>
    </div>
</div>

<footer>
    <p>Laravel CRUD Lab © 2025</p>
</footer>

</body>
</html>
