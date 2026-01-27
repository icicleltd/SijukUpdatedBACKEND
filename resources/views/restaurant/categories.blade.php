@extends('tyro-dashboard::layouts.admin')

@section('title', 'Categories - ' . $restaurant->name)

@section('breadcrumb')
    <a href="{{ route('restaurant.index') }}">Restaurants</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('restaurant.dashboard') }}">{{ $restaurant->name }}</a>
    <span class="breadcrumb-separator">/</span>
    <span>Categories</span>
@endsection

@section('content')
    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Categories</h1>
                <p class="page-description">Manage menu categories</p>
            </div>
            <button class="btn btn-primary" onclick="alert('Add Category functionality to be implemented')">Add Category</button>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Food Items</th>
                        <th>Sort Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td style="font-weight: 500;">{{ $category->name }}</td>
                            <td class="text-secondary">{{ $category->description ?? '-' }}</td>
                            <td>{{ $category->food_items_count ?? 0 }} items</td>
                            <td>{{ $category->sort_order }}</td>
                            <td>
                                <span class="badge badge-{{ $category->is_active ? 'success' : 'secondary' }}">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-ghost">Edit</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="card-footer">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
