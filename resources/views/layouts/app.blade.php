<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Thriftly') — {{ __('messages.app_tagline') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/thriftly.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand text-success d-flex align-items-center gap-2" href="{{ route('home') }}">
            <i class="bi bi-bag-heart-fill"></i>
            <span>Thriftly</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#thriftlyNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="thriftlyNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('catalog.index', 'products.show') ? 'active fw-bold text-success' : '' }}" href="{{ route('catalog.index') }}">
                        <i class="bi bi-grid me-1"></i>{{ __('messages.catalog') }}
                    </a>
                </li>

                @auth
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-bold text-success' : '' }}" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i>{{ __('messages.dashboard') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.curation.*') ? 'active fw-bold text-success' : '' }}" href="{{ route('admin.curation.index') }}">
                                <i class="bi bi-patch-check me-1"></i>{{ __('messages.curation') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active fw-bold text-success' : '' }}" href="{{ route('admin.orders.index') }}">
                                <i class="bi bi-receipt me-1"></i>{{ __('messages.orders_monitor') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active fw-bold text-success' : '' }}" href="{{ route('admin.categories.index') }}">
                                <i class="bi bi-tags me-1"></i>{{ __('messages.categories') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active fw-bold text-success' : '' }}" href="{{ route('admin.reviews.index') }}">
                                <i class="bi bi-star me-1"></i>{{ __('messages.reviews_moderation') }}
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('member.dashboard', 'seller.*', 'buyer.*', 'profile.*') ? 'active fw-bold text-success' : '' }}" href="{{ route('member.dashboard') }}">
                                <i class="bi bi-person-circle me-1"></i>{{ __('messages.dashboard') }}
                            </a>
                        </li>

                        @php $unreadCount = auth()->user()->unreadMessagesCount(); @endphp
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('chat.*') ? 'active fw-bold text-success' : '' }}" href="{{ route('chat.index') }}">
                                <i class="bi bi-chat-dots me-1"></i>{{ __('messages.chat_inbox') }}
                                @if($unreadCount > 0)
                                    <span class="badge bg-danger rounded-pill ms-1">{{ $unreadCount }}</span>
                                @endif
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
                @auth
                    @if(auth()->user()->isMember())
                        <a href="{{ route('seller.products.create') }}" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold">
                            <i class="bi bi-plus-lg me-1"></i>{{ __('messages.sell') }}
                        </a>
                    @endif
                @endauth

                <div class="btn-group btn-group-sm" role="group" aria-label="Language switcher">
                    <a href="{{ route('lang.switch', 'id') }}" class="btn {{ app()->getLocale() === 'id' ? 'btn-dark' : 'btn-outline-secondary' }}">ID</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="btn {{ app()->getLocale() === 'en' ? 'btn-dark' : 'btn-outline-secondary' }}">EN</a>
                </div>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">{{ __('messages.login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-success rounded-pill px-3">{{ __('messages.register') }}</a>
                @else
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light border rounded-pill dropdown-toggle d-flex align-items-center gap-2 py-1 pe-3" type="button" data-bs-toggle="dropdown">
                            <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="avatar-img">
                            <span class="fw-semibold">{{ '@' . auth()->user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2">
                            <li class="px-3 py-2">
                                <div class="fw-bold small">{{ '@' . auth()->user()->name }}</div>
                                <span class="badge badge-soft-success text-uppercase mt-1">{{ auth()->user()->role }}</span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item small" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}">
                                    <i class="bi bi-person me-2 text-muted"></i>{{ __('messages.dashboard') }}
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item small" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-sliders me-2 text-muted"></i>{{ __('messages.edit_profile') }}
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST"
                                      data-confirm="true"
                                      data-confirm-title="{{ __('messages.logout') }}"
                                      data-confirm-message="{{ __('messages.confirm_logout') }}"
                                      data-confirm-btn="{{ __('messages.logout') }}"
                                      data-confirm-variant="danger">
                                    @csrf
                                    <button type="submit" class="dropdown-item small text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>{{ __('messages.logout') }}
                                    </button>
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
        <div class="alert alert-soft-success alert-dismissible fade show shadow-sm d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check-circle-fill text-success fs-5"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
            <div class="fw-semibold"><i class="bi bi-exclamation-circle-fill me-1"></i>{{ __('messages.error_occurred') }}</div>
            <ul class="mb-0 mt-1 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

{{-- Centralized Two-Step Verification Modal --}}
<div class="modal fade" id="confirmActionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom bg-white">
                <h6 class="modal-title fw-bold d-flex align-items-center gap-2 mb-0">
                    <i id="confirmModalIcon" class="bi bi-shield-check text-success"></i>
                    <span id="confirmModalTitle">{{ __('messages.confirm_modal_title') }}</span>
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-3">
                <p id="confirmModalMessage" class="small text-secondary mb-0"></p>
                <div id="confirmCheckWrap" class="form-check mt-3 pt-2 border-top d-none">
                    <input class="form-check-input" type="checkbox" id="confirmStepCheckbox">
                    <label class="form-check-label small fw-semibold text-dark" for="confirmStepCheckbox">
                        {{ __('messages.confirm_step_check') }}
                    </label>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light py-2">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">
                    {{ __('messages.cancel') }}
                </button>
                <button type="button" id="confirmModalProceedBtn" class="btn btn-sm btn-success rounded-pill px-4 fw-semibold">
                    {{ __('messages.confirm_proceed') }}
                </button>
            </div>
        </div>
    </div>
</div>

<footer class="bg-white border-top py-3 mt-auto">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 text-muted small">
        <div>
            <strong class="text-success"><i class="bi bi-bag-heart-fill me-1"></i>Thriftly</strong> &mdash; {{ __('messages.app_tagline') }}
        </div>
        <div>&copy; {{ date('Y') }} Thriftly</div>
    </div>
</footer>

<script src="{{ asset('bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('confirmActionModal');
    if (!modalEl) return;

    const modal = new bootstrap.Modal(modalEl);
    const titleEl = document.getElementById('confirmModalTitle');
    const msgEl = document.getElementById('confirmModalMessage');
    const iconEl = document.getElementById('confirmModalIcon');
    const checkWrap = document.getElementById('confirmCheckWrap');
    const checkbox = document.getElementById('confirmStepCheckbox');
    const proceedBtn = document.getElementById('confirmModalProceedBtn');

    let pendingForm = null;

    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form.matches('form[data-confirm="true"]')) return;
        if (form.dataset.confirmed === 'true') return;

        if (!form.checkValidity()) {
            e.preventDefault();
            form.reportValidity();
            return;
        }

        e.preventDefault();
        pendingForm = form;

        const variant = form.dataset.confirmVariant || 'success';
        const requiresCheck = form.dataset.confirmCheck === 'true';

        titleEl.textContent = form.dataset.confirmTitle || @json(__('messages.confirm_modal_title'));
        msgEl.textContent = form.dataset.confirmMessage || @json(__('messages.confirm_delete'));
        proceedBtn.textContent = form.dataset.confirmBtn || @json(__('messages.confirm_proceed'));

        proceedBtn.className = 'btn btn-sm rounded-pill px-4 fw-semibold btn-' + variant;
        iconEl.className = variant === 'danger'
            ? 'bi bi-exclamation-triangle-fill text-danger'
            : (variant === 'warning' ? 'bi bi-exclamation-circle-fill text-warning' : 'bi bi-shield-check text-success');

        checkbox.checked = false;
        if (requiresCheck) {
            checkWrap.classList.remove('d-none');
            proceedBtn.disabled = true;
        } else {
            checkWrap.classList.add('d-none');
            proceedBtn.disabled = false;
        }

        modal.show();
    });

    checkbox.addEventListener('change', function () {
        proceedBtn.disabled = !checkbox.checked;
    });

    proceedBtn.addEventListener('click', function () {
        if (!pendingForm) return;
        pendingForm.dataset.confirmed = 'true';
        modal.hide();
        pendingForm.submit();
    });
});
</script>
@stack('scripts')
</body>
</html>
