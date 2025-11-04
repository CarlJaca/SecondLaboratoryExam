<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="{{ asset('css/product-style.css') }}">
</head>
<body>

<header>
    <h1>Edit Product</h1>
    <a href="{{ route('products.index') }}" class="btn view">← Back to List</a>
</header>

<div class="container">
    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name:</label>
        <input type="text" name="name" value="{{ $product->name }}" required>

        <label>Description:</label>
        <textarea name="description" required>{{ $product->description }}</textarea>

        <label>Price:</label>
        <input type="number" step="0.01" name="price" value="{{ $product->price }}" required>

        <button type="submit" class="submit-btn">Update Product</button>
    </form>
</div>

<footer>
    <p>Laravel CRUD Lab © 2025</p>
</footer>

</body>
</html>
