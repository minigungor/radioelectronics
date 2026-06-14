@extends('layouts.app')

@section('content')

<h1 class="mb-4">
    Radioelectronics Store
</h1>

<form method="GET" class="row mb-4">

    <div class="col-md-4">

        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Search products..."
            value="{{ request('search') }}"
        >

    </div>

    <div class="col-md-4">

        <select
            name="category"
            class="form-control"
        >

            <option value="">
                All Categories
            </option>

            @foreach($categories as $category)

                <option
                    value="{{ $category->id }}"
                    @selected(request('category') == $category->id)
                >
                    {{ $category->name }}
                </option>

            @endforeach

        </select>

    </div>

    <div class="col-md-2">

        <button class="btn btn-primary w-100">
            Filter
        </button>

    </div>

</form>

<div class="row">

    @foreach($products as $product)

        <div class="col-md-3 mb-4">

            <div class="card h-100">

                @if($product->image)

                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        class="card-img-top"
                        style="height: 200px; object-fit: cover;"
                    >

                @endif

                <div class="card-body">

                    <h5>
                        {{ $product->title }}
                    </h5>

                    <p>
                        KGS {{ $product->price }}
                    </p>

                    <a
                        href="{{ route('shop.show', $product) }}"
                        class="btn btn-dark"
                    >
                        View
                    </a>

                </div>

            </div>

        </div>

    @endforeach

</div>

{{ $products->withQueryString()->links() }}

@endsection