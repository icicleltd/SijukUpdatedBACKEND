@extends('tyro-dashboard::layouts.admin')

@section('title', 'Staff - ' . $restaurant->name)

@section('breadcrumb')
    <a href="{{ route('tyro-dashboard.index') }}">Dashboard</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('restaurant.index') }}">Restaurants</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('admin.restaurant.details', $restaurant->id) }}">{{ $restaurant->name }}</a>
    <span class="breadcrumb-separator">/</span>
    <span>Staff</span>
@endsection

@section('content')
    @include('admin.restaurant._restaurant-selector')

    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Staff Members</h1>
                <p class="page-description">Manage your team</p>
            </div>
            <button class="btn btn-primary" onclick="alert('Add Staff functionality to be implemented')">Add Staff</button>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Hired Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staff as $member)
                        <tr>
                            <td style="font-weight: 500;">{{ $member->user->name ?? 'Unknown' }}</td>
                            <td>{{ $member->user->email ?? '-' }}</td>
                            <td style="text-transform: capitalize;">{{ $member->role }}</td>
                            <td>{{ $member->hired_date ? \Carbon\Carbon::parse($member->hired_date)->format('M d, Y') : '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $member->is_active ? 'success' : 'secondary' }}">
                                    {{ $member->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-ghost">Edit</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">No staff members found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($staff->hasPages())
            <div class="card-footer">
                {{ $staff->links() }}
            </div>
        @endif
    </div>
@endsection
