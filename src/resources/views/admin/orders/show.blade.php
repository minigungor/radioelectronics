@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    Order #{{ $order->id }}
</h1>

<div class="card mb-4">

    <div class="card-body">

        <p>
            <strong>User:</strong>
            {{ $order->user->email }}
        </p>

        <p>
            <strong>Total:</strong>
            KGS {{ $order->total_price }}
        </p>

        <p>

            <strong>Phone:</strong>

            {{ $order->phone }}

        </p>

        <p>
            <strong>Address:</strong>
            {{ $order->delivery_address }}
        </p>

        <p>
            <strong>Payment:</strong>
            {{ $order->payment_method }}
        </p>

    </div>

</div>

<h3 class="mb-3">
    Change Status
</h3>

<form
    action="{{ route('admin.orders.update', $order) }}"
    method="POST"
    class="mb-5"
>

    @csrf
    @method('PUT')

    <div class="row">

        <div class="col-md-4">

            <select
                name="status"
                class="form-control"
            >

                <option value="pending">
                    Pending
                </option>

                <option value="processing">
                    Processing
                </option>

                <option value="completed">
                    Completed
                </option>

                <option value="cancelled">
                    Cancelled
                </option>

            </select>

        </div>

        <div class="col-md-2">

            <button class="btn btn-primary">
                Update
            </button>

        </div>

    </div>

</form>

<h3 class="mb-3">
    Order Items
</h3>

<table class="table">

    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
    </tr>

    @foreach($order->items as $item)

        <tr>

            <td>
                {{ $item->product->title }}
            </td>

            <td>
                KGS {{ $item->price }}
            </td>

            <td>
                {{ $item->quantity }}
            </td>

        </tr>

    @endforeach

</table>

@endsection