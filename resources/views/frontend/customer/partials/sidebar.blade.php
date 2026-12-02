<aside class="col-lg-3 col-md-4">
    <div class="customer-sidebar">
        <div class="customer-profile">
            <div class="profile-avatar">
                {{ mb_strtoupper(mb_substr(auth('customer')->user()->name ?: 'C', 0, 1)) }}
            </div>
            <h2>{{ auth('customer')->user()->name ?: 'Customer' }}</h2>
            <p>{{ auth('customer')->user()->email ?: auth('customer')->user()->phone }}</p>
        </div>

        <nav class="customer-menu" aria-label="Customer navigation">
            <a href="{{ route('customer.dashboard') }}" class="customer-menu-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('customer.orders') }}" class="customer-menu-item {{ request()->routeIs('customer.orders*') ? 'active' : '' }}">
                <i class="fa-solid fa-box"></i><span>Orders</span>
            </a>
            <a href="{{ route('customer.profile') }}" class="customer-menu-item {{ request()->routeIs('customer.profile*') ? 'active' : '' }}">
                <i class="fa-solid fa-user"></i><span>Profile</span>
            </a>
            <a href="{{ route('customer.address') }}" class="customer-menu-item {{ request()->routeIs('customer.address*') ? 'active' : '' }}">
                <i class="fa-solid fa-location-dot"></i><span>Address</span>
            </a>
            <a href="{{ route('customer.settings') }}" class="customer-menu-item {{ request()->routeIs('customer.settings*') ? 'active' : '' }}">
                <i class="fa-solid fa-gear"></i><span>Settings</span>
            </a>
            <a href="{{ route('customer.logout') }}" class="customer-menu-item logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span>
            </a>
        </nav>
    </div>
</aside>
