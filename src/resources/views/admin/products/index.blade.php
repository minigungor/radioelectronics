@extends('layouts.app')

@section('content')

<h1>Products</h1>

<a href="{{ route('products.create') }}"
   class="btn btn-primary mb-3">
    Create Product
</a>

<table class="table">

    <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Title</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Actions</th>
    </tr>

    @foreach($products as $product)

        <tr>

            <td>{{ $product->id }}</td>

            <td>

                @if($product->image)

                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        width="80"
                    >

                @endif

            </td>

            <td>{{ $product->title }}</td>

            <td>KGS {{ $product->price }}</td>

            <td>{{ $product->quantity }}</td>

            <td>

                <a
                    href="{{ route('products.edit', $product) }}"
                    class="btn btn-warning"
                >
                    Edit
                </a>

                <form
                    action="{{ route('products.destroy', $product) }}"
                    method="POST"
                    class="d-inline"
                >
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">
                        Delete
                    </button>

                </form>

            </td>

        </tr>

    @endforeach

</table>

{{ $products->links() }}

@endsection