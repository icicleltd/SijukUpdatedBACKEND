@extends('tyro-dashboard::layouts.admin')

@section('title', 'Menu Items - ' . $restaurant->name)

@section('breadcrumb')
    <a href="{{ route('tyro-dashboard.index') }}">Dashboard</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('restaurant.index') }}">Restaurants</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('admin.restaurant.details', $restaurant->id) }}">{{ $restaurant->name }}</a>
    <span class="breadcrumb-separator">/</span>
    <span>Menu Items</span>
@endsection

@section('content')
    @include('admin.restaurant._restaurant-selector')

    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Food Items</h1>
                <p class="page-description">Manage menu items</p>
            </div>
            <button class="btn btn-primary" onclick="alert('Create functionality to be implemented')">Add Item</button>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>
                                @if($item->image)
                                    <img src="{{ $item->image }}" alt="{{ $item->name }}" style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">
                                @else
                                    <div style="width: 40px; height: 40px; background: #eee; border-radius: 4px;"></div>
                                @endif
                            </td>
                            <td style="font-weight: 500;">
                                {{ $item->name }}
                                @if($item->is_vegetarian) <span title="Vegetarian">🥗</span> @endif
                            </td>
                            <td>{{ $item->category->name ?? '-' }}</td>
                            <td>{{ '$' . number_format($item->price, 2) }}</td>
                            <td>
                                <span class="badge badge-{{ $item->is_available ? 'success' : 'danger' }}">
                                    {{ $item->is_available ? 'Available' : 'Unavailable' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-ghost">Edit</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">No food items found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
            <div class="card-footer">
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection
