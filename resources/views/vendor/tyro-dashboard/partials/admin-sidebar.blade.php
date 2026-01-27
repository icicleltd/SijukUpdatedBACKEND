<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="{{ route('tyro-dashboard.index') }}" class="sidebar-logo">
            <div class="sidebar-logo-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <span class="sidebar-logo-text">{{ $branding['app_name'] ?? config('app.name', 'Laravel') }}</span>
        </a>
    </div>

    <nav class="sidebar-nav">
        <!-- Main Menu / Admin Dashboard -->
        @php
            $isSuperAdmin = auth()->check() && auth()->user()->hasRole('super-admin');
            $hasRestaurantRole =
                auth()->check() &&
                (auth()->user()->hasRole('restaurant-owner') ||
                    auth()->user()->hasRole('Restaurant Owner') ||
                    auth()->user()->hasRole('staff'));
        @endphp

        <!-- Show Admin Dashboard for super-admin or users without restaurant role -->
        @if ($isSuperAdmin || !$hasRestaurantRole)
            <div class="sidebar-section">
                <div class="sidebar-section-title">{{ $isSuperAdmin ? 'Super Admin' : 'Menu' }}</div>
                <a href="{{ route('tyro-dashboard.index') }}"
                    class="sidebar-link {{ request()->routeIs('tyro-dashboard.index') || (request()->is('dashboard') && $isSuperAdmin) ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>
            </div>
        @endif

        <!-- Restaurant Menu -->
        @if ($isSuperAdmin || $hasRestaurantRole)
            <div class="sidebar-section">
                <div class="sidebar-section-title">Restaurant</div>
                @if ($isSuperAdmin)
                    <a href="/restaurant/index"
                        class="sidebar-link {{ request()->is('restaurant/index') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        All Restaurants
                    </a>
                    @php
                        // Get first restaurant or selected restaurant for super admin links
                        $selectedRestaurant = null;
                        if (session()->has('active_restaurant_id')) {
                            $selectedRestaurant = \App\Models\Restaurant::find(session('active_restaurant_id'));
                        }
                        if (!$selectedRestaurant) {
                            $selectedRestaurant = \App\Models\Restaurant::first();
                        }
                        $restaurantId = $selectedRestaurant ? $selectedRestaurant->id : null;
                    @endphp
                    <a href="{{ $restaurantId ? route('admin.restaurant.pos', $restaurantId) : route('restaurant.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.restaurant.pos') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        POS System
                    </a>
                    <a href="{{ $restaurantId ? route('admin.restaurant.orders', $restaurantId) : route('restaurant.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.restaurant.orders') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Orders
                    </a>
                    <a href="{{ $restaurantId ? route('admin.restaurant.menu-items', $restaurantId) : route('restaurant.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.restaurant.menu-items') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Menu Items
                    </a>
                    <a href="{{ $restaurantId ? route('admin.restaurant.inventory', $restaurantId) : route('restaurant.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.restaurant.inventory') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Inventory
                    </a>
                    <a href="{{ $restaurantId ? route('admin.restaurant.bookings', $restaurantId) : route('restaurant.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.restaurant.bookings') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Bookings
                    </a>
                    <a href="{{ $restaurantId ? route('admin.restaurant.staff', $restaurantId) : route('restaurant.index') }}"
                        class="sidebar-link {{ request()->routeIs('admin.restaurant.staff') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Staff
                    </a>
                @else
                    {{-- Restaurant Owner and Staff Menu --}}
                    <a href="/restaurant/dashboard"
                        class="sidebar-link {{ request()->is('restaurant/dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Dashboard
                    </a>
                    <a href="/restaurant/pos" class="sidebar-link {{ request()->is('restaurant/pos') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        POS System
                    </a>
                    <a href="/restaurant/orders"
                        class="sidebar-link {{ request()->is('restaurant/orders*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Orders
                    </a>
                    @if (auth()->user()->hasRole('restaurant-owner') ||
                            auth()->user()->hasRole('Restaurant Owner'))
                        <a href="/restaurant/food-items"
                            class="sidebar-link {{ request()->is('restaurant/food-items*') ? 'active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            Menu Items
                        </a>
                        <a href="/restaurant/inventory"
                            class="sidebar-link {{ request()->is('restaurant/inventory*') ? 'active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            Inventory
                        </a>
                        <a href="/restaurant/staff"
                            class="sidebar-link {{ request()->is('restaurant/staff*') ? 'active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Staff
                        </a>
                    @endif
                    <a href="/restaurant/tables"
                        class="sidebar-link {{ request()->is('restaurant/tables*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        Tables & Bookings
                    </a>
                @endif
            </div>
        @endif

        <!-- Admin Menu (for super-admin only, shown separately) -->
        @if ($isSuperAdmin)
            <div class="sidebar-section">
                <div class="sidebar-section-title">Administration</div>
                <a href="{{ route('tyro-dashboard.users.index') }}"
                    class="sidebar-link {{ request()->routeIs('tyro-dashboard.users.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Users
                </a>
                <a href="{{ route('tyro-dashboard.roles.index') }}"
                    class="sidebar-link {{ request()->routeIs('tyro-dashboard.roles.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    Roles
                </a>
                <a href="{{ route('tyro-dashboard.privileges.index') }}"
                    class="sidebar-link {{ request()->routeIs('tyro-dashboard.privileges.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                    Privileges
                </a>
            </div>
        @endif

        @if (!empty(config('tyro-dashboard.resources')))
            <div class="sidebar-section">
                <div class="sidebar-section-title">Resources</div>
                @foreach (config('tyro-dashboard.resources') as $key => $resource)
                    @php
                        // Check access (logic duplicated from Controller for view)
                        $canAccess = true;
                        if (isset($resource['roles']) && !empty($resource['roles'])) {
                            $canAccess = false;
                            $user = auth()->user();
                            if ($user && method_exists($user, 'tyroRoleSlugs')) {
                                $userRoles = $user->tyroRoleSlugs();
                                // Check allowed roles
                                foreach ($resource['roles'] as $role) {
                                    if (in_array($role, $userRoles)) {
                                        $canAccess = true;
                                        break;
                                    }
                                }
                                // Check readonly roles (if not already allowed)
                                if (!$canAccess && isset($resource['readonly']) && !empty($resource['readonly'])) {
                                    foreach ($resource['readonly'] as $role) {
                                        if (in_array($role, $userRoles)) {
                                            $canAccess = true;
                                            break;
                                        }
                                    }
                                }
                            }
                        }
                    @endphp

                    @if ($canAccess)
                        <a href="{{ route('tyro-dashboard.resources.index', $key) }}"
                            class="sidebar-link {{ request()->is('*resources/' . $key . '*') ? 'active' : '' }}">
                            @if (isset($resource['icon']))
                                {!! $resource['icon'] !!}
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            @endif
                            {{ $resource['title'] }}
                        </a>
                    @endif
                @endforeach
            </div>
        @endif

        <!-- <div class="sidebar-section">
            <div class="sidebar-section-title">Examples</div>
            <a href="{{ route('tyro-dashboard.components') }}" class="sidebar-link {{ request()->routeIs('tyro-dashboard.components') || request()->routeIs('tyro-dashboard.examples.components') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2H6a2 2 0 01-2-2V6z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 6a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2V6z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 15a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2H6a2 2 0 01-2-2v-3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 15a2 2 0 012-2h3a2 2 0 012 2v3a2 2 0 01-2 2h-3a2 2 0 01-2-2v-3z" />
                </svg>
                Dashboard Components
            </a>

            <a href="{{ route('tyro-dashboard.widgets') }}" class="sidebar-link {{ request()->routeIs('tyro-dashboard.widgets') || request()->routeIs('tyro-dashboard.examples.widgets') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5h6v6H5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 13h6v6h-6z" />
                </svg>
                Widgets
            </a>
        </div> -->
    </nav>
</aside>
