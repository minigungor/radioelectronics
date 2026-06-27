@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    Checkout
</h1>

<form
    action="{{ route('checkout.store') }}"
    method="POST"
>

    @csrf

    <div class="mb-3">

        <label>
            Phone
        </label>

        <input
            type="phone"
            name="phone"
            class="form-control"
        >

    </div>

    <div class="mb-3">

        <label>
            Delivery Address
        </label>

        <input
            type="text"
            name="delivery_address"
            class="form-control"
        >

    </div>

    <div class="mb-3">

        <label>
            Payment Method
        </label>

        <select
            name="payment_method"
            class="form-control"
        >

            <option value="cash">
                Cash
            </option>

            <option value="card">
                Card
            </option>

        </select>

    </div>

    <h3 class="mb-4">
        Total: KGS {{ $total }}
    </h3>

    <button class="btn btn-success">
        Place Order
    </button>

</form>

@endsection