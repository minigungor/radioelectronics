@extends('layouts.app')

@section('content')

<h1>Edit Product</h1>

<form
    action="{{ route('products.update', $product) }}"
    method="POST"
    enctype="multipart/form-data"
>

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Title</label>

        <input
            type="text"
            name="title"
            value="{{ $product->title }}"
            class="form-control"
        >

    </div>

    <div class="mb-3">

        <label>Description</label>

        <textarea
            name="description"
            class="form-control"
        >{{ $product->description }}</textarea>

    </div>

    <div class="mb-3">

        <label>Price</label>

        <input
            type="number"
            step="0.01"
            name="price"
            value="{{ $product->price }}"
            class="form-control"
        >

    </div>

    <div class="mb-3">

        <label>Quantity</label>

        <input
            type="number"
            name="quantity"
            value="{{ $product->quantity }}"
            class="form-control"
        >

    </div>

    <div class="mb-3">

        <label>
            Category
        </label>

        <select
            name="category_id"
            class="form-control"
        >

            <option value="">
                No Category
            </option>

            @foreach($categories as $category)

                <option
                    value="{{ $category->id }}"
                    @selected($product->category_id == $category->id)
                >

                    {{ $category->name }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Image</label>

        <input
            type="file"
            name="image"
            class="form-control"
        >

    </div>

    <button class="btn btn-primary">
        Update
    </button>

</form>

@endsection