@extends('tyro-dashboard::layouts.admin')

@section('title', 'Restaurants')

@section('breadcrumb')
    <a href="{{ route('tyro-dashboard.index') }}">Dashboard</a>
    <span class="breadcrumb-separator">/</span>
    <span>Restaurants</span>
@endsection

@section('content')
    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Restaurants</h1>
                <p class="page-description">Manage all restaurant locations and their details.</p>
            </div>
            @if (auth()->user()->hasRole('super-admin'))
                <button onclick="openCreateModal()" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Create Restaurant
                </button>
            @endif
        </div>
    </div>

    <!-- Filters -->
    <div class="card" style="margin-bottom: 1rem;">
        <div class="card-body">
            <form action="{{ route('restaurant.index') }}" method="GET">
                <div class="filters-bar">
                    <div class="search-box">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" id="search" class="form-input"
                            placeholder="Search restaurants..." value="{{ request('search') }}">
                    </div>
                    <div class="filter-group">
                        <label class="filter-label">Status:</label>
                        <select name="status" id="status-filter" class="form-select" style="min-width: 150px;">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive
                            </option>
                            <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended
                            </option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-secondary">Apply Filters</button>
                    @if (request()->hasAny(['search', 'status']))
                        <a href="{{ route('restaurant.index') }}" class="btn btn-ghost">Clear Filters</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Restaurants Table -->
    <div class="card">
        @if ($restaurants->count())
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Restaurant</th>
                            <th>Location</th>
                            <th>Contact</th>
                            <th>Owner</th>
                            <th>Status</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($restaurants as $restaurant)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        @if ($restaurant->logo)
                                            <img src="{{ $restaurant->logo }}" alt="{{ $restaurant->name }}"
                                                style="width: 40px; height: 40px; border-radius: var(--radius-md); object-fit: cover;">
                                        @else
                                            <div
                                                style="width: 40px; height: 40px; border-radius: var(--radius-md); background: linear-gradient(135deg, var(--primary), var(--primary-dark)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                                {{ strtoupper(substr($restaurant->name, 0, 2)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div style="font-weight: 500;">{{ $restaurant->name }}</div>
                                            <div style="font-size: 0.875rem; color: var(--text-secondary);">
                                                {{ Str::limit($restaurant->description, 40) ?: 'No description' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 0.875rem;">
                                        <div>{{ $restaurant->city }}, {{ $restaurant->country }}</div>
                                        @if ($restaurant->postal_code)
                                            <div style="color: var(--text-secondary);">{{ $restaurant->postal_code }}</div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 0.875rem;">
                                        <div>{{ $restaurant->email }}</div>
                                        <div style="color: var(--text-secondary);">{{ $restaurant->phone }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-size: 0.875rem;">{{ $restaurant->owner->name }}</div>
                                </td>
                                <td>
                                    <span
                                        class="badge badge-{{ $restaurant->status === 'active' ? 'success' : ($restaurant->status === 'suspended' ? 'danger' : 'secondary') }}">
                                        {{ ucfirst($restaurant->status) }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                        <a href="{{ route('restaurant.switch', $restaurant->id) }}"
                                            class="btn btn-sm btn-primary">
                                            Open
                                        </a>
                                        <button onclick="viewRestaurant({{ $restaurant->id }})"
                                            class="btn btn-sm btn-secondary">
                                            Details
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="card-body" style="text-align: center; padding: 3rem;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    style="width: 64px; height: 64px; margin: 0 auto 1rem; color: var(--text-tertiary);">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <h3 style="margin-bottom: 0.5rem; font-size: 1.25rem; font-weight: 600;">No Restaurants Available</h3>
                <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">Get started by creating your first
                    restaurant</p>
                @if (auth()->user()->hasRole('super-admin'))
                    <button onclick="openCreateModal()" class="btn btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            style="width: 20px; height: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Create Your First Restaurant
                    </button>
                @endif
            </div>
        @endif
    </div>

    <!-- Create Restaurant Modal -->
    <div id="createModal" class="modal-overlay" style="display: none;">
        <div class="modal-container" style="max-width: 800px;">
            <div class="modal-header">
                <h2 class="modal-title">Create New Restaurant</h2>
                <button type="button" onclick="closeCreateModal()" class="modal-close">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="createRestaurantForm">
                <div class="modal-body">
                    <div class="form-section">
                        <h3 class="form-section-title">Restaurant Information</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Restaurant Name *</label>
                                <input type="text" name="name" required class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" required class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone *</label>
                                <input type="tel" name="phone" required class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">City *</label>
                                <input type="text" name="city" required class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Country *</label>
                                <input type="text" name="country" required class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Postal Code</label>
                                <input type="text" name="postal_code" class="form-input">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Address *</label>
                            <textarea name="address" required rows="2" class="form-input"></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="3" class="form-input"></textarea>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">Owner Account</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Owner Name *</label>
                                <input type="text" name="owner_name" required class="form-input">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Owner Email *</label>
                                <input type="email" name="owner_email" required class="form-input">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password (leave blank for auto-generated)</label>
                            <input type="password" name="owner_password" class="form-input">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="closeCreateModal()" class="btn btn-secondary">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Create Restaurant
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCreateModal() {
            document.getElementById('createModal').style.display = 'flex';
        }

        function closeCreateModal() {
            document.getElementById('createModal').style.display = 'none';
            document.getElementById('createRestaurantForm').reset();
        }

        function viewRestaurant(id) {
            window.location.href = `/restaurant/switch/${id}`;
        }

        // Form submission
        document.getElementById('createRestaurantForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Creating...';

            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);

            try {
                const response = await fetch('/api/restaurants', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                            'content') || ''
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (response.ok) {
                    // Redirect to refresh the page with new restaurant
                    window.location.href = '{{ route('restaurant.index') }}';
                } else {
                    // Show error message
                    const errors = result.errors || {};
                    const errorMessages = Object.values(errors).flat().join('\n') || result.message ||
                        'Failed to create restaurant';
                    alert('Error:\n' + errorMessages);
                }
            } catch (error) {
                console.error('Error creating restaurant:', error);
                alert('Error: Failed to create restaurant. Please try again.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });
    </script>
@endsection
