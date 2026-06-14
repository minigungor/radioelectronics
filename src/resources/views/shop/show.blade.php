@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col-md-6">

        @if($product->image)

            <img
                src="{{ asset('storage/' . $product->image) }}"
                class="img-fluid"
            >

        @endif

    </div>

    <div class="col-md-6">

        <h1>
            {{ $product->title }}
        </h1>

        <h3 class="mb-3">
            KGS {{ $product->price }}
        </h3>

        <p>

            <strong>Rating:</strong>

            {{ $product->averageRating() ?: 0 }}/5

        </p>

        <p>
            {{ $product->description }}
        </p>

        <form
            action="{{ route('cart.add', $product) }}"
            method="POST"
            class="mb-4"
        >

            @csrf

            <button class="btn btn-success">
                Add To Cart
            </button>

        </form>

        <p>

            <strong>Quantity:</strong>

            {{ $product->quantity }}

        </p>

        @if($product->category)

            <p>

                <strong>Category:</strong>

                {{ $product->category->name }}

            </p>

        @endif

        @auth

            <hr>

            <h3 class="mb-3">
                Add Review
            </h3>

            <form
                action="{{ route('reviews.store', $product) }}"
                method="POST"
            >

                @csrf

                <div class="mb-3">

                    <label>
                        Rating
                    </label>

                    <select
                        name="rating"
                        class="form-control"
                    >

                        <option value="5">5</option>
                        <option value="4">4</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="1">1</option>

                    </select>

                </div>

                <div class="mb-3">

                    <label>
                        Comment
                    </label>

                    <textarea
                        name="comment"
                        class="form-control"
                    ></textarea>

                </div>

                <button class="btn btn-primary">
                    Submit Review
                </button>

            </form>

        @endauth

    </div>

</div>

<hr>

<h3 class="mb-4">
    Reviews
</h3>

@forelse($product->reviews as $review)

    <div class="card mb-3">

        <div class="card-body">

            <h5>

                {{ $review->user->name }}

                — {{ $review->rating }}/5

            </h5>

            <p>
                {{ $review->comment }}
            </p>

        </div>

    </div>

@empty

    <div class="alert alert-info">

        No reviews yet

    </div>

@endforelse


@endsection