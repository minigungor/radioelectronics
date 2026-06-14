@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    Orders
</h1>

<table class="table">

    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Total</th>
        <th>Status</th>
        <th>Date</th>
        <th></th>
    </tr>

    @foreach($orders as $order)

        <tr>

            <td>
                #{{ $order->id }}
            </td>

            <td>
                {{ $order->user->email }}
            </td>

            <td>
                KGS {{ $order->total_price }}
            </td>

            <td>
                {{ $order->status }}
            </td>

            <td>
                {{ $order->created_at }}
            </td>

            <td>

                <a
                    href="{{ route('admin.orders.show', $order) }}"
                    class="btn btn-dark"
                >
                    View
                </a>

            </td>

        </tr>

    @endforeach

</table>

{{ $orders->links() }}

@endsection