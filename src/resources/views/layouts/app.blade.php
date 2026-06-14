<!DOCTYPE html>
<html>
<head>
    <title>Radioelectronics Store</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a href="/" class="navbar-brand">
            <img
                src="{{ asset('logo.svg') }}"
                height="50" width="150"
            >
        </a>

        <div class="d-flex align-items-center gap-2">

            <a
                href="/"
                class="btn btn-outline-light"
            >
                Shop
            </a>

            <a
                href="{{ route('cart.index') }}"
                class="btn btn-outline-light"
            >
                Cart
            </a>

            <a
                href="{{ route('orders.index') }}"
                class="btn btn-outline-light"
            >
                Orders
            </a>

            @auth

                @if(auth()->user()->role === 'admin')

                    <a
                        href="/admin/products"
                        class="btn btn-warning"
                    >
                        Admin
                    </a>

                    <a
                        href="{{ route('categories.index') }}"
                        class="btn btn-secondary"
                    >
                        Categories
                    </a>

                    <a
                        href="{{ route('admin.orders.index') }}"
                        class="btn btn-info"
                    >
                        Orders Admin
                    </a>

                @endif

                <form
                    action="{{ route('logout') }}"
                    method="POST"
                >

                    @csrf

                    <button class="btn btn-danger">
                        Logout
                    </button>

                </form>

            @else

                <a
                    href="{{ route('login') }}"
                    class="btn btn-light"
                >
                    Login
                </a>

                <a
                    href="{{ route('register') }}"
                    class="btn btn-primary"
                >
                    Register
                </a>

            @endauth

        </div>

    </div>

</nav>

<main class="container mt-4">

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @yield('content')

</main>

<footer class="bg-dark text-light mt-5 py-4">

    <div class="container">

        <div class="row">

            <div class="col-md-4">

                <h5>
                    Радиоэлектроника
                </h5>

                <p>
                    Online store of electronic components,
                    Arduino boards, modules and radio equipment.
                </p>

            </div>

            <div class="col-md-4">

                <h5>
                    Navigation
                </h5>

                <ul class="list-unstyled">

                    <li>
                        <a
                            href="/"
                            class="text-light text-decoration-none"
                        >
                            Home
                        </a>
                    </li>

                    <li>
                        <a
                            href="{{ route('cart.index') }}"
                            class="text-light text-decoration-none"
                        >
                            Cart
                        </a>
                    </li>

                    @auth

                        <li>
                            <a
                                href="{{ route('orders.index') }}"
                                class="text-light text-decoration-none"
                            >
                                Orders
                            </a>
                        </li>

                    @endauth

                </ul>

            </div>

            <div class="col-md-4">

                <h5>
                    Contacts
                </h5>

                <p class="mb-1">
                    Email: xxxhellperxxx@gmail.com
                </p>

                <p class="mb-1">
                    Phone: +996 770 119 937
                </p>

                <p>
                    Bishkek, Kyrgyzstan
                </p>

            </div>

        </div>

        <hr class="border-secondary">

        <div class="text-center">

            © {{ date('Y') }} Радиоэлектроника.
            All rights reserved.

        </div>

    </div>

</footer>

</body>
</html>