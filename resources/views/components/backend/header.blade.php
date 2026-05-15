<header class="backend-header d-flex align-items-center justify-content-between px-3 shadow-sm">
    <div class="d-flex align-items-center">
        <!-- Sidebar Toggle -->
        <button class="btn btn-outline-secondary border-0 me-3 sidebar-toggle" type="button"
            aria-label="Toggle Sidebar">
            <i class="bi bi-list fs-4"></i>
        </button>
        <!-- Optional Breadcrumb or Page Title -->
        <h5 class="mb-0 d-none d-md-block fw-semibold text-truncate" style="max-width: 300px;">
            {{ $title ?? 'Dashboard' }}
        </h5>
    </div>

    <!-- Right Side Actions -->
    <div class="d-flex align-items-center gap-2">
        <!-- Theme Toggle -->
        <button class="btn btn-outline-secondary border-0 rounded-circle" type="button" id="theme-toggle"
            aria-label="Toggle Theme" title="Toggle Light/Dark Mode">
            <i class="bi bi-moon fs-5" id="theme-icon"></i>
        </button>

        <!-- Notifications Dropdown -->
        <div class="dropdown">
            <button class="btn btn-outline-secondary border-0 rounded-circle position-relative" type="button"
                id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
                <i class="bi bi-bell fs-5"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    style="font-size: 0.65rem;">
                    3
                    <span class="visually-hidden">unread messages</span>
                </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="notificationDropdown"
                style="width: 300px;">
                <li>
                    <h6 class="dropdown-header">Notifications</h6>
                </li>
                <li>
                    <a class="dropdown-item py-2 border-bottom" href="#">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1 text-primary">New Order #1234</h6>
                            <small class="text-muted">3 mins ago</small>
                        </div>
                        <p class="mb-1 small text-truncate">User placed a new order.</p>
                    </a>
                </li>
                <li>
                    <a class="dropdown-item py-2 border-bottom" href="#">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1 text-warning">Low Stock Alert</h6>
                            <small class="text-muted">1 hr ago</small>
                        </div>
                        <p class="mb-1 small text-truncate">Nike Shoes stock is below 5 units.</p>
                    </a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item text-center small text-primary" href="#">View all notifications</a></li>
            </ul>
        </div>

        <!-- Profile Dropdown -->
        @php
            $user = null;
            $role = 'Administrator';
            if (Auth::guard('admin')->check()) {
                $user = Auth::guard('admin')->user();
            }
        @endphp
        <div class="dropdown ms-2">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-body"
                id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name ?? 'User') }}&background=random"
                    alt="Profile" width="36" height="36" class="rounded-circle me-2 border border-2 border-primary">
                <div class="d-none d-md-block small lh-sm">
                    <span class="d-block fw-semibold">{{ $user->name ?? 'User' }}</span>
                    <span class="text-muted" style="font-size: 0.8rem;">{{ $role }}</span>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="profileDropdown">
                <li>
                    <div class="dropdown-header d-md-none border-bottom mb-2 pb-2">
                        <strong>{{ $user->name ?? 'User' }}</strong>
                        <br><span class="text-muted small">{{ $role }}</span>
                    </div>
                </li>
                <li><a class="dropdown-item py-2" href="#"><i class="bi bi-person me-2"></i>My Profile</a></li>
                @if(Auth::guard('admin')->check())
                    <li><a class="dropdown-item py-2 text-primary fw-medium" href="{{ route('admin.developer.index') }}"><i
                                class="bi bi-gear-fill me-2"></i>Developer Settings</a></li>
                @endif
                <li><a class="dropdown-item py-2" href="{{ route('admin.settings.index') }}"><i
                            class="bi bi-gear me-2"></i>Settings</a></li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>