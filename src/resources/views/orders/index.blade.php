@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    My Orders
</h1>

<table class="table">

    <tr>
        <th>ID</th>
        <th>Total</th>
        <th>Status</th>
        <th>Date</th>
    </tr>

    @foreach($orders as $order)

        <tr>

            <td>
                #{{ $order->id }}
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

        </tr>

    @endforeach

</table>

@endsection