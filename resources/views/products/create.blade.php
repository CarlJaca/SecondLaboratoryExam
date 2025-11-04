<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link rel="stylesheet" href="{{ asset('css/product-style.css') }}">
</head>
<body>

<header>
    <h1>Add New Product</h1>
    <a href="{{ route('products.index') }}" class="btn view">← Back to List</a>
</header>

<div class="container">
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Description:</label>
        <textarea name="description" required></textarea>

        <label>Price:</label>
        <input type="number" step="0.01" name="price" required>

        <button type="submit" class="submit-btn">Save Product</button>
    </form>
</div>

<footer>
    <p>Laravel CRUD Lab © 2025</p>
</footer>

</body>
</html>
