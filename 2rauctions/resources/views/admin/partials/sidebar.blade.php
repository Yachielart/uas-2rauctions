<div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <i class="bi bi-asterisk"></i>
        <span>E-Auction</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">
        <!-- Group: Menu -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Menu</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') || request()->is('dashboard') ? 'active' : '' }}"
                        title="Dashboard">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Group: Components -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Components</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.user.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('admin.user.*') || request()->is('user') ? 'active' : '' }}"
                        title="User">
                        <i class="bi bi-people"></i>
                        <span>User</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.barang.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('admin.barang.*') || request()->is('barang') ? 'active' : '' }}"
                        title="Barang">
                        <i class="bi bi-box-seam"></i>
                        <span>Barang</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.pemenang.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('admin.pemenang.*') || request()->is('pemenang') ? 'active' : '' }}"
                        title="Pemenang">
                        <i class="bi bi-trophy"></i>
                        <span>Pemenang</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.contact.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}"
                        title="Contact">
                        <i class="bi bi-envelope"></i>
                        <span>Contact</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Sidebar Profile Card -->
    <div class="sidebar-profile">
        <img src="{{ asset('admin/assets/images/avatar.png') }}" alt="Administrator" class="sidebar-profile-img"
            onerror="this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=256&auto=format&fit=crop'">
        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">{{ auth()->user()->name ?? 'Administrator' }}</div>
            <div class="sidebar-profile-email">{{ auth()->user()->email ?? 'admin@email.com' }}</div>
        </div>
    </div>
</div>