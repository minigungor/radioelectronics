@extends('layouts.app')

@section('content')

<h1>Categories</h1>

<a
    href="{{ route('categories.create') }}"
    class="btn btn-primary mb-3"
>
    Create Category
</a>

<table class="table">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Slug</th>
        <th>Actions</th>
    </tr>

    @foreach($categories as $category)

        <tr>

            <td>{{ $category->id }}</td>

            <td>{{ $category->name }}</td>

            <td>{{ $category->slug }}</td>

            <td>

                <a
                    href="{{ route('categories.edit', $category) }}"
                    class="btn btn-warning"
                >
                    Edit
                </a>

                <form
                    action="{{ route('categories.destroy', $category) }}"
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

{{ $categories->links() }}

@endsection