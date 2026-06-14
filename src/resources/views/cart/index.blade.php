@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    Shopping Cart
</h1>

@if(count($cart) > 0)

    @php
        $total = 0;
    @endphp

    <table class="table">

        <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Actions</th>
        </tr>

        @foreach($cart as $item)

            @php
                $subtotal = $item['price'] * $item['quantity'];

                $total += $subtotal;
            @endphp

            <tr>

                <td>

                    @if($item['image'])

                        <img
                            src="{{ asset('storage/' . $item['image']) }}"
                            width="80"
                        >

                    @endif

                </td>

                <td>
                    {{ $item['title'] }}
                </td>

                <td>
                    KGS {{ $item['price'] }}
                </td>

                <td>

                    <form
                        action="{{ route('cart.update', $item['id']) }}"
                        method="POST"
                        class="d-flex"
                    >

                        @csrf

                        <input
                            type="number"
                            name="quantity"
                            value="{{ $item['quantity'] }}"
                            min="1"
                            class="form-control me-2"
                            style="width: 100px;"
                        >

                        <button class="btn btn-primary">
                            Update
                        </button>

                    </form>

                </td>

                <td>
                    KGS {{ $subtotal }}
                </td>

                <td>

                    <form
                        action="{{ route('cart.remove', $item['id']) }}"
                        method="POST"
                    >

                        @csrf

                        <button class="btn btn-danger">
                            Remove
                        </button>

                    </form>

                </td>

            </tr>

        @endforeach

    </table>

    <h3 class="mb-4">
        Total: KGS {{ $total }}
    </h3>

    <a
        href="{{ route('checkout.index') }}"
        class="btn btn-success"
    >
        Proceed To Checkout
    </a>

@else

    <div class="alert alert-info">

        Cart is empty

    </div>

@endif

@endsection