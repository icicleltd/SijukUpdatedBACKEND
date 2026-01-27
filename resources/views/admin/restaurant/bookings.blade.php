@extends('tyro-dashboard::layouts.admin')

@section('title', 'Bookings - ' . $restaurant->name)

@section('breadcrumb')
    <a href="{{ route('tyro-dashboard.index') }}">Dashboard</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('restaurant.index') }}">Restaurants</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('admin.restaurant.details', $restaurant->id) }}">{{ $restaurant->name }}</a>
    <span class="breadcrumb-separator">/</span>
    <span>Bookings</span>
@endsection

@section('content')
    @include('admin.restaurant._restaurant-selector')

    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Bookings</h1>
                <p class="page-description">Manage reservations</p>
            </div>
            <button class="btn btn-primary" onclick="alert('New Booking functionality to be implemented')">New Booking</button>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Customer</th>
                        <th>Table</th>
                        <th>Party Size</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>
                                <div style="font-weight: 500;">{{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}</div>
                                <div class="text-secondary" style="font-size: 0.875rem;">{{ \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') }}</div>
                            </td>
                            <td>
                                <div>{{ $booking->customer_name }}</div>
                                <div class="text-secondary" style="font-size: 0.875rem;">{{ $booking->customer_phone }}</div>
                            </td>
                            <td>{{ $booking->table ? $booking->table->table_number : 'Unassigned' }}</td>
                            <td>{{ $booking->party_size }}</td>
                            <td>
                                @php
                                    $statusClasses = [
                                        'pending' => 'warning',
                                        'confirmed' => 'info',
                                        'seated' => 'success',
                                        'completed' => 'secondary',
                                        'cancelled' => 'danger',
                                        'no_show' => 'danger'
                                    ];
                                    $badgeClass = $statusClasses[$booking->status] ?? 'secondary';
                                @endphp
                                <span class="badge badge-{{ $badgeClass }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-ghost">View</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">No bookings found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bookings->hasPages())
            <div class="card-footer">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
@endsection
