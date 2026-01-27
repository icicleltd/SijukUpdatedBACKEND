@extends('tyro-dashboard::layouts.admin')

@section('title', 'Orders - ' . $restaurant->name)

@section('breadcrumb')
    <a href="{{ route('restaurant.index') }}">Restaurants</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('restaurant.dashboard') }}">{{ $restaurant->name }}</a>
    <span class="breadcrumb-separator">/</span>
    <span>Orders</span>
@endsection

@section('content')
    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Orders</h1>
                <p class="page-description">Manage restaurant orders</p>
            </div>
            <!-- <a href="#" class="btn btn-primary">New Order</a> -->
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Orders</h3>
            <div class="card-actions">
                <!-- Filter form could go here properly -->
             </div>
        </div>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Type</th>
                        <th>Customer</th>
                        <th>Table</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td style="font-weight: 500;">{{ $order->order_number ?? '#' . $order->id }}</td>
                            <td style="text-transform: capitalize;">{{ str_replace('_', ' ', $order->order_type) }}</td>
                            <td>{{ $order->customer_name ?: 'Guest' }}</td>
                            <td>{{ $order->table ? 'Table ' . $order->table->table_number : '-' }}</td>
                            <td>{{ '$' . number_format($order->total_amount, 2) }}</td>
                            <td>
                                @php
                                    $statusClasses = [
                                        'pending' => 'warning',
                                        'confirmed' => 'info',
                                        'preparing' => 'primary',
                                        'ready' => 'success',
                                        'completed' => 'secondary',
                                        'cancelled' => 'danger'
                                    ];
                                    $badgeClass = $statusClasses[$order->status] ?? 'secondary';
                                @endphp
                                <span class="badge badge-{{ $badgeClass }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="text-secondary">{{ $order->created_at->format('M d, H:i') }}</td>
                            <td>
                                <!-- Actions like view details could be added here -->
                                <button class="btn btn-sm btn-ghost">View</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-secondary">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="card-footer">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
