@extends('tyro-dashboard::layouts.admin')

@section('title', 'Inventory - ' . $restaurant->name)

@section('breadcrumb')
    <a href="{{ route('tyro-dashboard.index') }}">Dashboard</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('restaurant.index') }}">Restaurants</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('admin.restaurant.details', $restaurant->id) }}">{{ $restaurant->name }}</a>
    <span class="breadcrumb-separator">/</span>
    <span>Inventory</span>
@endsection

@section('content')
    @include('admin.restaurant._restaurant-selector')

    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Inventory</h1>
                <p class="page-description">Manage stock and supplies</p>
            </div>
            <button class="btn btn-primary" onclick="alert('Add Stock functionality to be implemented')">Add Item</button>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>SKU</th>
                        <th>Stock Level</th>
                        <th>Unit</th>
                        <th>Reorder Level</th>
                        <th>Supplier</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td style="font-weight: 500;">{{ $item->name }}</td>
                            <td class="text-secondary">{{ $item->sku ?? '-' }}</td>
                            <td>
                                <span class="{{ ($item->current_stock ?? $item->current_quantity ?? 0) <= ($item->minimum_stock ?? $item->reorder_level ?? 0) ? 'text-danger fw-bold' : '' }}">
                                    {{ $item->current_stock ?? $item->current_quantity ?? 0 }}
                                </span>
                            </td>
                            <td>{{ $item->unit }}</td>
                            <td>{{ $item->minimum_stock ?? $item->reorder_level ?? '-' }}</td>
                            <td>{{ $item->supplier->name ?? '-' }}</td>
                            <td>
                                <button class="btn btn-sm btn-ghost">Adjust</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-secondary">No inventory items found.</td>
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
