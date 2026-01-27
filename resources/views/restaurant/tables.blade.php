@extends('tyro-dashboard::layouts.admin')

@section('title', 'Tables - ' . $restaurant->name)

@section('breadcrumb')
    <a href="{{ route('restaurant.index') }}">Restaurants</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('restaurant.dashboard') }}">{{ $restaurant->name }}</a>
    <span class="breadcrumb-separator">/</span>
    <span>Tables</span>
@endsection

@section('content')
    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Tables</h1>
                <p class="page-description">Manage floor plan and tables</p>
            </div>
            <button class="btn btn-primary" onclick="alert('Add Table functionality to be implemented')">Add Table</button>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Table #</th>
                        <th>Capacity</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tables as $table)
                        <tr>
                            <td style="font-weight: 500;">{{ $table->table_number }}</td>
                            <td>{{ $table->capacity }} Persons</td>
                            <td>{{ $table->location ?? '-' }}</td>
                            <td>
                                @php
                                    $statusClasses = [
                                        'available' => 'success',
                                        'occupied' => 'danger',
                                        'reserved' => 'warning',
                                        'maintenance' => 'secondary'
                                    ];
                                    $statusClass = $statusClasses[$table->status] ?? 'secondary';
                                @endphp
                                <span class="badge badge-{{ $statusClass }}">
                                    {{ ucfirst($table->status) }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-ghost">Edit</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-secondary">No tables found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
