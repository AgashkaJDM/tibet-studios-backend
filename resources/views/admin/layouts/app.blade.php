<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Tibet Studios</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <button type="button" class="btn btn-outline-light btn-sm d-lg-none me-2"
                        data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Open menu">
                    <i class="bi bi-list"></i>
                </button>
                <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Tibet Studios</a>
            </div>
            <a href="{{ route('admin.profile') }}" class="navbar-text text-decoration-none">
                <i class="bi bi-person-circle me-1"></i>{{ auth('admin')->user()->name }}
            </a>
        </div>
    </nav>

    <div class="d-flex">
        <aside id="sidebar" class="offcanvas-lg offcanvas-start bg-white border-end flex-shrink-0"
               style="width: 240px; min-height: calc(100vh - 56px);">
            <div class="offcanvas-header d-lg-none">
                <h5 class="offcanvas-title">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Close"></button>
            </div>

            <div class="offcanvas-body d-flex flex-column p-3">
                <ul class="nav nav-pills flex-column gap-1">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : 'text-dark' }}">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.categories.index') }}"
                           class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : 'text-dark' }}">
                            <i class="bi bi-grid me-2"></i>Categories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.products.index') }}"
                           class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : 'text-dark' }}">
                            <i class="bi bi-box-seam me-2"></i>Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.banners.index') }}"
                           class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : 'text-dark' }}">
                            <i class="bi bi-images me-2"></i>Banners
                        </a>
                    </li>
                </ul>

                <form method="POST" action="{{ route('admin.logout') }}" class="mt-auto pt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-dark w-100">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-grow-1 p-3 p-lg-4" style="min-width: 0;">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
