@extends('tyro-dashboard::layouts.admin')

@section('title', 'Restaurant Details - ' . $restaurant->name)

@section('breadcrumb')
    <a href="{{ route('tyro-dashboard.index') }}">Dashboard</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('restaurant.index') }}">Restaurants</a>
    <span class="breadcrumb-separator">/</span>
    <span>{{ $restaurant->name }}</span>
@endsection

@section('content')
    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">{{ $restaurant->name }}</h1>
                <p class="page-description">Restaurant details and analytics</p>
            </div>
            <span class="badge badge-{{ $restaurant->status === 'active' ? 'success' : 'secondary' }}">
                {{ ucfirst($restaurant->status) }}
            </span>
        </div>
    </div>

    <!-- Restaurant Information Card -->
    <div class="card" style="margin-bottom: 1.5rem;">
        <div class="card-header">
            <h3 class="card-title">Restaurant Information</h3>
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
                <div>
                    <div style="margin-bottom: 1rem;">
                        <label style="font-size: 0.875rem; color: var(--text-secondary); font-weight: 500;">Name</label>
                        <div style="font-size: 1rem; margin-top: 0.25rem;">{{ $restaurant->name }}</div>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="font-size: 0.875rem; color: var(--text-secondary); font-weight: 500;">Email</label>
                        <div style="font-size: 1rem; margin-top: 0.25rem;">{{ $restaurant->email }}</div>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="font-size: 0.875rem; color: var(--text-secondary); font-weight: 500;">Phone</label>
                        <div style="font-size: 1rem; margin-top: 0.25rem;">{{ $restaurant->phone }}</div>
                    </div>
                </div>
                <div>
                    <div style="margin-bottom: 1rem;">
                        <label style="font-size: 0.875rem; color: var(--text-secondary); font-weight: 500;">Address</label>
                        <div style="font-size: 1rem; margin-top: 0.25rem;">
                            {{ $restaurant->address }}<br>
                            {{ $restaurant->city }}, {{ $restaurant->state }} {{ $restaurant->postal_code }}<br>
                            {{ $restaurant->country }}
                        </div>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="font-size: 0.875rem; color: var(--text-secondary); font-weight: 500;">Owner</label>
                        <div style="font-size: 1rem; margin-top: 0.25rem;">{{ $restaurant->owner->name ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>
            @if($restaurant->description)
            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border);">
                <label style="font-size: 0.875rem; color: var(--text-secondary); font-weight: 500;">Description</label>
                <div style="font-size: 1rem; margin-top: 0.25rem; color: var(--text-secondary);">
                    {!! $restaurant->description !!}
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid" style="margin-bottom: 1.5rem;">
        <div class="stat-card">
            <div class="stat-icon stat-icon-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Today's Orders</div>
                <div class="stat-value">{{ number_format($stats['today']['orders'] ?? 0) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-success">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Today's Revenue</div>
                <div class="stat-value">${{ number_format($stats['today']['revenue'] ?? 0, 2) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-warning">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Active Orders</div>
                <div class="stat-value">{{ number_format($stats['today']['active_orders'] ?? 0) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-info">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Available Tables</div>
                <div class="stat-value">{{ number_format($stats['tables']['available'] ?? 0) }}/{{ number_format($stats['tables']['total'] ?? 0) }}</div>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="stats-grid" style="margin-bottom: 1.5rem;">
        <div class="stat-card">
            <div class="stat-icon stat-icon-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Orders</div>
                <div class="stat-value">{{ number_format($stats['total']['orders'] ?? 0) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-success">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value">${{ number_format($stats['total']['revenue'] ?? 0, 2) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-info">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Menu Items</div>
                <div class="stat-value">{{ number_format($stats['total']['food_items'] ?? 0) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-warning">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Staff Members</div>
                <div class="stat-value">{{ number_format($stats['total']['staff'] ?? 0) }}</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Quick Actions</h3>
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <a href="{{ route('admin.restaurant.pos', $restaurant->id) }}" class="btn btn-primary" style="justify-content: center;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    POS System
                </a>
                <a href="{{ route('admin.restaurant.orders', $restaurant->id) }}" class="btn btn-secondary" style="justify-content: center;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Orders
                </a>
                <a href="{{ route('admin.restaurant.menu-items', $restaurant->id) }}" class="btn btn-secondary" style="justify-content: center;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Menu Items
                </a>
                <a href="{{ route('admin.restaurant.inventory', $restaurant->id) }}" class="btn btn-secondary" style="justify-content: center;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Inventory
                </a>
                <a href="{{ route('admin.restaurant.bookings', $restaurant->id) }}" class="btn btn-secondary" style="justify-content: center;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Bookings
                </a>
                <a href="{{ route('admin.restaurant.staff', $restaurant->id) }}" class="btn btn-secondary" style="justify-content: center;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Staff
                </a>
            </div>
        </div>
    </div>
@endsection
