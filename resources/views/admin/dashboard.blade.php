@extends('tyro-dashboard::layouts.admin')

@section('title', 'Super Admin Dashboard')

@section('breadcrumb')
<span>Dashboard</span>
@endsection

@section('content')
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1 class="page-title">Super Admin Dashboard</h1>
            <p class="page-description">Overall site statistics and analytics</p>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid" style="margin-bottom: 1.5rem;">
    <div class="stat-card">
        <div class="stat-icon stat-icon-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Total Restaurants</div>
            <div class="stat-value">{{ number_format($stats['restaurants']['total'] ?? 0) }}</div>
            <div class="stat-sublabel">{{ $stats['restaurants']['active'] ?? 0 }} active</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">New Users (30 Days)</div>
            <div class="stat-value">{{ number_format($stats['users']['new_last_30_days'] ?? 0) }}</div>
            <div class="stat-sublabel">{{ $stats['users']['new_today'] ?? 0 }} today</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Total Staff</div>
            <div class="stat-value">{{ number_format($stats['staff']['total'] ?? 0) }}</div>
            <div class="stat-sublabel">{{ $stats['staff']['new_last_30_days'] ?? 0 }} new (30 days)</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-warning">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value">${{ number_format($stats['sales']['total_revenue'] ?? 0, 2) }}</div>
            <div class="stat-sublabel">${{ number_format($stats['sales']['average_order_value'] ?? 0, 2) }} avg/order</div>
        </div>
    </div>
</div>

<!-- Second Row Stats -->
<div class="stats-grid" style="margin-bottom: 1.5rem;">
    <div class="stat-card">
        <div class="stat-icon stat-icon-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Total Orders</div>
            <div class="stat-value">{{ number_format($stats['sales']['total_orders'] ?? 0) }}</div>
            <div class="stat-sublabel">{{ number_format($stats['sales']['completed_orders'] ?? 0) }} completed</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Low Stock Items</div>
            <div class="stat-value">{{ number_format($stats['inventory']['low_stock_items'] ?? 0) }}</div>
            <div class="stat-sublabel">{{ number_format($stats['inventory']['restaurants_with_low_stock'] ?? 0) }} restaurants affected</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Out of Stock</div>
            <div class="stat-value">{{ number_format($stats['inventory']['out_of_stock_items'] ?? 0) }}</div>
            <div class="stat-sublabel">{{ number_format($stats['inventory']['restaurants_out_of_stock'] ?? 0) }} restaurants</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon stat-icon-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
            </svg>
        </div>
        <div class="stat-content">
            <div class="stat-label">Top Restaurant</div>
            <div class="stat-value" style="font-size: 1.25rem;">
                @if($stats['top_restaurant']['by_revenue'] && ($stats['top_restaurant']['by_revenue']->total_revenue ?? 0) > 0)
                    {{ strlen($stats['top_restaurant']['by_revenue']->name) > 15 ? substr($stats['top_restaurant']['by_revenue']->name, 0, 15) . '...' : $stats['top_restaurant']['by_revenue']->name }}
                @else
                    N/A
                @endif
            </div>
            <div class="stat-sublabel">
                @if($stats['top_restaurant']['by_revenue'] && $stats['top_restaurant']['by_revenue']->total_revenue > 0)
                    ${{ number_format($stats['top_restaurant']['by_revenue']->total_revenue, 2) }}
                @else
                    No data
                @endif
            </div>
        </div>
    </div>
</div>

<div class="grid-2" style="margin-bottom: 1.5rem; gap: 1.5rem;">
    <!-- Sales Trend Chart -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Sales Trend (Last 7 Days)</h3>
        </div>
        <div class="card-body" style="padding: 1.5rem;">
            <canvas id="salesChart" style="height: 250px;"></canvas>
        </div>
    </div>

    <!-- Top Restaurants -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Top Restaurants by Revenue</h3>
            <a href="{{ route('restaurant.index') }}" class="btn btn-sm btn-ghost">View All</a>
        </div>
        <div class="card-body" style="padding: 0;">
            @if(isset($stats['top_restaurants']) && $stats['top_restaurants']->count())
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Restaurant</th>
                            <th>Revenue</th>
                            <th>Orders</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['top_restaurants'] as $restaurant)
                        <tr>
                            <td>
                                <a href="{{ route('restaurant.switch', $restaurant->id) }}" style="text-decoration: none; font-weight: 500;">
                                    {{ $restaurant->name }}
                                </a>
                            </td>
                            <td>${{ number_format($restaurant->total_revenue ?? 0, 2) }}</td>
                            <td>{{ number_format($restaurant->completed_orders_count ?? 0) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="empty-state" style="padding: 2rem;">
                <p class="empty-state-description">No restaurants found.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<div class="grid-2" style="margin-bottom: 1.5rem; gap: 1.5rem;">
    <!-- Recent Orders -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Orders</h3>
            <a href="{{ route('restaurant.orders') }}" class="btn btn-sm btn-ghost">View All</a>
        </div>
        <div class="card-body" style="padding: 0;">
            @if(isset($stats['recent_orders']) && $stats['recent_orders']->count())
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Restaurant</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['recent_orders'] as $order)
                        <tr>
                            <td style="font-weight: 500;">{{ $order->order_number }}</td>
                            <td>{{ $order->restaurant->name ?? 'N/A' }}</td>
                            <td>${{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                <span class="badge badge-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'info') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td style="font-size: 0.875rem; color: var(--text-secondary);">
                                {{ $order->created_at->format('H:i') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="empty-state" style="padding: 2rem;">
                <p class="empty-state-description">No orders found.</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Recent Users -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Users</h3>
            <a href="{{ route('tyro-dashboard.users.index') }}" class="btn btn-sm btn-ghost">View All</a>
        </div>
        <div class="card-body" style="padding: 0;">
            @if(isset($stats['users']['recent']) && $stats['users']['recent']->count())
            <div class="table-container">
                <table class="table">
                    <tbody>
                        @foreach($stats['users']['recent'] as $user)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="user-cell-avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="user-cell-info">
                                        <div class="user-cell-name">{{ $user->name }}</div>
                                        <div class="user-cell-email">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="text-align: right;">
                                <span class="badge badge-success">Active</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="empty-state" style="padding: 2rem;">
                <p class="empty-state-description">No users found.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Policy Violations / Alerts -->
@if(($stats['inventory']['restaurants_with_low_stock'] ?? 0) > 0 || ($stats['inventory']['restaurants_out_of_stock'] ?? 0) > 0)
<div class="card" style="border-left: 4px solid var(--danger); margin-top: 1.5rem;">
    <div class="card-header">
        <h3 class="card-title" style="color: var(--danger);">⚠️ Inventory Alerts</h3>
    </div>
    <div class="card-body">
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            @if(($stats['inventory']['restaurants_out_of_stock'] ?? 0) > 0)
            <div style="padding: 1rem; background: rgba(239, 68, 68, 0.1); border-radius: 0.5rem;">
                <strong style="color: var(--danger);">{{ $stats['inventory']['restaurants_out_of_stock'] }} restaurants</strong> have items out of stock.
            </div>
            @endif
            @if(($stats['inventory']['restaurants_with_low_stock'] ?? 0) > 0)
            <div style="padding: 1rem; background: rgba(245, 158, 11, 0.1); border-radius: 0.5rem;">
                <strong style="color: var(--warning);">{{ $stats['inventory']['restaurants_with_low_stock'] }} restaurants</strong> have low stock items.
            </div>
            @endif
        </div>
    </div>
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Sales Trend Chart
    const salesData = @json($stats['sales_trend'] ?? []);
    
    if (salesData.length > 0) {
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: salesData.map(d => new Date(d.date).toLocaleDateString()),
                datasets: [{
                    label: 'Revenue',
                    data: salesData.map(d => parseFloat(d.revenue || 0)),
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Orders',
                    data: salesData.map(d => parseInt(d.orders || 0)),
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value;
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        beginAtZero: true,
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                }
            }
        });
    } else {
        const chartContainer = document.getElementById('salesChart').parentElement;
        chartContainer.style.display = 'flex';
        chartContainer.style.alignItems = 'center';
        chartContainer.style.justifyContent = 'center';
        chartContainer.style.minHeight = '250px';
        chartContainer.innerHTML = '<p style="text-align: center; color: var(--text-secondary); padding: 2rem; margin: 0;">No sales data available</p>';
    }
</script>
@endsection
