<!-- START: Top Navbar Component -->
<header class="navbar-custom">
    <div class="navbar-left">
        <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
            id="desktop-sidebar-toggle" aria-label="Minimize Sidebar">
            <i class="bi bi-chevron-bar-left"></i>
        </button>
        <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" aria-label="Toggle Navigation">
            <i class="bi bi-list"></i>
        </button>
    </div>

    <!-- Greeting Navbar -->
    <div class="navbar-greeting">
        <h5 class="mb-0 fw-semibold">
            Hallo, {{ auth()->user()->name ?? 'Administrator' }}!
        </h5>
        <small class="text-muted">Selamat datang kembali di halaman admin.</small>
    </div>

    <!-- Right actions -->
    <div class="navbar-actions">
        <button class="navbar-action-btn me-1" aria-label="Toggle Fullscreen" id="btn-fullscreen">
            <i class="bi bi-arrows-fullscreen"></i>
        </button>

        <div class="dropdown">
            <button class="navbar-action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                aria-expanded="false" id="btn-notifications" data-bs-auto-close="outside">
                <i class="bi bi-bell"></i>
                <span class="navbar-action-badge"></span>
            </button>
            <div class="dropdown-menu dropdown-menu-end dropdown-menu-notification p-0"
                aria-labelledby="btn-notifications">
                <div class="notification-header">
                    <h6 class="notification-title">Notifications</h6>
                    <button class="btn-clear-all" type="button">Mark all read</button>
                </div>
                <div class="notification-list">
                    <a href="#" class="notification-item">
                        <div class="notification-icon bg-success text-white">
                            <i class="bi bi-wallet2"></i>
                        </div>
                        <div class="notification-content">
                            <p class="notification-text">New sale received: <strong>$150.00</strong></p>
                            <span class="notification-time">2 mins ago</span>
                        </div>
                        <span class="notification-unread-dot"></span>
                    </a>
                    <a href="#" class="notification-item">
                        <div class="notification-icon bg-primary text-white">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                        <div class="notification-content">
                            <p class="notification-text">New user registered: <strong>John Doe</strong></p>
                            <span class="notification-time">1 hour ago</span>
                        </div>
                        <span class="notification-unread-dot"></span>
                    </a>
                    <a href="#" class="notification-item">
                        <div class="notification-icon bg-warning text-dark">
                            <i class="bi bi-box-seam-fill"></i>
                        </div>
                        <div class="notification-content">
                            <p class="notification-text">Stock running low: <strong>Hoodie</strong></p>
                            <span class="notification-time">3 hours ago</span>
                        </div>
                    </a>
                </div>
                <a href="#" class="notification-footer">View All Notifications</a>
            </div>
        </div>

        <!-- Profile Dropdown -->
        <div class="dropdown ms-2">
            <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                aria-expanded="false" id="profile-dropdown">
                <i class="bi bi-person-circle fs-5"></i>
                <span class="navbar-profile-name d-none d-md-inline">{{ auth()->user()->name ?? 'Administrator' }}</span>
                <i class="bi bi-chevron-down navbar-profile-caret"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
                <li class="dropdown-header">Welcome !</li>
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> My Account</a></li>
                <li><a class="dropdown-item" href="{{ url('/') }}"><i class="bi bi-globe"></i> Lihat Website</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
<!-- END: Top Navbar Component -->