@extends('tyro-dashboard::layouts.admin')

@section('title', 'Restaurant Dashboard - ' . $restaurant->name)

@section('breadcrumb')
    <a href="{{ route('restaurant.index') }}">Restaurants</a>
    <span class="breadcrumb-separator">/</span>
    <span>{{ $restaurant->name }}</span>
@endsection

@section('content')
    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">{{ $restaurant->name }}</h1>
                <p class="page-description">Restaurant dashboard and analytics</p>
            </div>
            <span class="badge badge-{{ $restaurant->status === 'active' ? 'success' : 'secondary' }}">
                {{ ucfirst($restaurant->status) }}
            </span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon stat-icon-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <div class="stat-content">
                <div class="stat-label">Today's Orders</div>
                <div class="stat-value" id="today-orders">--</div>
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
                <div class="stat-value" id="today-revenue">--</div>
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
                <div class="stat-value" id="active-orders">--</div>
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
                <div class="stat-value" id="available-tables">--</div>
            </div>
        </div>
    </div>

    <div class="grid-2">
        <!-- Sales Chart -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Sales Trend (Last 7 Days)</h3>
            </div>
            <div class="card-body">
                <canvas id="salesChart" style="height: 250px;"></canvas>
            </div>
        </div>

        <!-- Top Selling Items -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Top Selling Items</h3>
            </div>
            <div class="card-body">
                <div id="top-items" style="display: flex; flex-direction: column; gap: 1rem;">
                    <p style="color: var(--text-secondary); text-align: center; padding: 2rem;">Loading...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent Orders</h3>
            <a href="/restaurant/orders" class="btn btn-sm btn-ghost">View All</a>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Type</th>
                        <th>Table</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody id="recent-orders">
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-secondary);">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const restaurantId = {{ $restaurant->id }};

        // Fetch dashboard data
        async function fetchDashboardData() {
            try {
                const response = await fetch(`/api/restaurants/${restaurantId}/dashboard/overview`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content') || ''
                    },
                    credentials: 'same-origin'
                });
                const data = await response.json();

                document.getElementById('today-orders').textContent = data.today.orders;
                document.getElementById('today-revenue').textContent = '$' + data.today.revenue.toFixed(2);
                document.getElementById('active-orders').textContent = data.today.active_orders;
                document.getElementById('available-tables').textContent = data.tables.available + '/' + data.tables
                    .total;
            } catch (error) {
                console.error('Error fetching dashboard data:', error);
            }
        }

        // Fetch sales chart
        async function fetchSalesChart() {
            try {
                const response = await fetch(`/api/restaurants/${restaurantId}/dashboard/sales?days=7`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content') || ''
                    },
                    credentials: 'same-origin'
                });
                const data = await response.json();

                const ctx = document.getElementById('salesChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.map(d => new Date(d.date).toLocaleDateString()),
                        datasets: [{
                            label: 'Revenue',
                            data: data.map(d => d.revenue),
                            borderColor: 'rgb(59, 130, 246)',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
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
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Error fetching sales chart:', error);
            }
        }

        // Fetch top items
        async function fetchTopItems() {
            try {
                const response = await fetch(`/api/restaurants/${restaurantId}/dashboard/top-items`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content') || ''
                    },
                    credentials: 'same-origin'
                });
                const data = await response.json();

                const container = document.getElementById('top-items');
                container.innerHTML = data.map((item, index) => `
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <span style="font-size: 1.125rem; font-weight: 700; color: var(--text-tertiary);">${index + 1}</span>
                        <div>
                            <p style="font-weight: 500;">${item.name}</p>
                            <p style="font-size: 0.875rem; color: var(--text-secondary);">${item.total_quantity} orders</p>
                        </div>
                    </div>
                    <span style="font-weight: 700; color: var(--success);">$${parseFloat(item.total_revenue).toFixed(2)}</span>
                </div>
            `).join('');
            } catch (error) {
                console.error('Error fetching top items:', error);
            }
        }

        // Fetch recent orders
        async function fetchRecentOrders() {
            try {
                const response = await fetch(`/api/restaurants/${restaurantId}/dashboard/recent-orders`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content') || ''
                    },
                    credentials: 'same-origin'
                });
                const data = await response.json();

                const container = document.getElementById('recent-orders');
                container.innerHTML = data.map(order => `
                <tr>
                    <td style="font-weight: 500;">${order.order_number}</td>
                    <td style="text-transform: capitalize;">${order.order_type.replace('_', ' ')}</td>
                    <td>${order.table ? 'Table ' + order.table.table_number : '-'}</td>
                    <td>$${parseFloat(order.total_amount).toFixed(2)}</td>
                    <td>
                        <span class="badge badge-${getStatusClass(order.status)}">
                            ${order.status}
                        </span>
                    </td>
                    <td style="font-size: 0.875rem; color: var(--text-secondary);">${new Date(order.created_at).toLocaleTimeString()}</td>
                </tr>
            `).join('');
            } catch (error) {
                console.error('Error fetching recent orders:', error);
            }
        }

        function getStatusClass(status) {
            const classes = {
                pending: 'warning',
                confirmed: 'info',
                preparing: 'primary',
                ready: 'success',
                completed: 'secondary',
                cancelled: 'danger'
            };
            return classes[status] || 'secondary';
        }

        // Initialize dashboard
        fetchDashboardData();
        fetchSalesChart();
        fetchTopItems();
        fetchRecentOrders();

        // Refresh data every 30 seconds
        setInterval(() => {
            fetchDashboardData();
            fetchRecentOrders();
        }, 30000);
    </script>
@endsection
