<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <link rel="stylesheet" href="{{ asset('css/product-style.css') }}">
</head>
<body>

<header>
    <h1>Product Management</h1>
    <a href="{{ route('products.create') }}" class="btn add">➕ Add Product</a>
</header>

<div class="container">
    <table>
        <thead>
            <tr>
                <th>Name</th><th>Description</th><th>Price</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->description }}</td>
                    <td>₱{{ $product->price }}</td>
                    <td>
                        <a href="{{ route('products.show', $product->id) }}" class="btn view">View</a>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn edit">Edit</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn delete" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<footer>
    <p>Laravel CRUD Lab © 2025</p>
</footer>

</body>
</html>
