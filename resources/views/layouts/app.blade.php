<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Thriftly') — {{ __('messages.app_tagline') }}</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/thriftly.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand text-success" href="{{ route('home') }}">
            Thriftly
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#thriftlyNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="thriftlyNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">
                        {{ __('messages.catalog') }}
                    </a>
                </li>

                @auth
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('admin.dashboard') }}">{{ __('messages.dashboard') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.curation.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.curation.index') }}">{{ __('messages.curation') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.payments.index') }}">{{ __('messages.payments') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.categories.index') }}">{{ __('messages.categories') }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.reviews.index') }}">{{ __('messages.reviews_moderation') }}</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('member.dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('member.dashboard') }}">{{ __('messages.dashboard') }}</a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('seller.*') ? 'active fw-semibold' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                                {{ __('messages.sell') }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('seller.products.create') }}">+ {{ __('messages.sell_item') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('seller.products.index') }}">{{ __('messages.my_products') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('seller.offers.index') }}">{{ __('messages.incoming_offers') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('seller.orders.index') }}">{{ __('messages.incoming_orders') }}</a></li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('buyer.*') ? 'active fw-semibold' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                                {{ __('messages.buy') }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('buyer.orders.index') }}">{{ __('messages.my_orders') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('buyer.offers.index') }}">{{ __('messages.my_offers') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('buyer.addresses.index') }}">{{ __('messages.my_addresses') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('buyer.reviews.index') }}">{{ __('messages.my_reviews') }}</a></li>
                            </ul>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2">
                @auth
                    @if(auth()->user()->isMember())
                        <a href="{{ route('seller.products.create') }}" class="btn btn-sm btn-success">
                            + {{ __('messages.sell') }}
                        </a>
                    @endif
                @endauth

                <div class="btn-group btn-group-sm" role="group" aria-label="Language switcher">
                    <a href="{{ route('lang.switch', 'id') }}" class="btn {{ app()->getLocale() === 'id' ? 'btn-success' : 'btn-outline-secondary' }}">ID</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="btn {{ app()->getLocale() === 'en' ? 'btn-success' : 'btn-outline-secondary' }}">EN</a>
                </div>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-success">{{ __('messages.login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-success">{{ __('messages.register') }}</a>
                @else
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-dark dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            {{ auth()->user()->name }}
                            <span class="badge bg-success text-uppercase ms-1">{{ auth()->user()->role }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">{{ __('messages.logout') }}</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>{{ __('messages.error_occurred') }}</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="bg-white border-top py-3 mt-auto">
    <div class="container text-center text-muted small">
        &copy; {{ date('Y') }} <strong>Thriftly</strong> — {{ __('messages.app_tagline') }}
    </div>
</footer>

<script src="{{ asset('bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
