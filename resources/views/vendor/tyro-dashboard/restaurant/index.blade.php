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
            <div class="filters-bar">
                <div class="search-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" id="search" class="form-input" placeholder="Search restaurants...">
                </div>
                <div class="filter-group">
                    <label class="filter-label">Status:</label>
                    <select id="status-filter" class="form-select" style="min-width: 150px;">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
                <button onclick="applyFilters()" class="btn btn-secondary">Apply Filters</button>
            </div>
        </div>
    </div>

    <!-- Restaurants Grid -->
    <div id="restaurants-grid" class="grid-2">
        <!-- Loading state -->
        <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
            <p style="color: var(--text-secondary);">Loading restaurants...</p>
        </div>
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
        let restaurants = [];

        async function fetchRestaurants() {
            try {
                const search = document.getElementById('search').value;
                const status = document.getElementById('status-filter').value;

                const params = new URLSearchParams();
                if (search) params.append('search', search);
                if (status) params.append('status', status);

                const response = await fetch(`/api/restaurants?${params}`, {
                    headers: {
                        'Authorization': 'Bearer ' + localStorage.getItem('token')
                    }
                });

                const data = await response.json();
                restaurants = data.data;
                displayRestaurants();
            } catch (error) {
                console.error('Error fetching restaurants:', error);
            }
        }

        function displayRestaurants() {
            const grid = document.getElementById('restaurants-grid');

            if (restaurants.length === 0) {
                grid.innerHTML =
                    '<div class="card" style="grid-column: 1 / -1; text-align: center; padding: 3rem;"><p style="color: var(--text-secondary);">No restaurants found</p></div>';
                return;
            }

            grid.innerHTML = restaurants.map(restaurant => `
        <div class="card">
            ${restaurant.cover_image ? `
                    <img src="${restaurant.cover_image}" alt="${restaurant.name}" style="width: 100%; height: 200px; object-fit: cover; border-radius: var(--radius-lg) var(--radius-lg) 0 0;">
                ` : `
                    <div style="width: 100%; height: 200px; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border-radius: var(--radius-lg) var(--radius-lg) 0 0;"></div>
                `}
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.75rem;">
                    <h3 class="card-title" style="margin: 0;">${restaurant.name}</h3>
                    <span class="badge badge-${getStatusClass(restaurant.status)}">${restaurant.status}</span>
                </div>
                
                <p style="color: var(--text-secondary); margin-bottom: 1rem; font-size: 0.875rem;">${restaurant.description || 'No description'}</p>
                
                <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1rem; font-size: 0.875rem; color: var(--text-secondary);">
                    <div><strong>📍</strong> ${restaurant.city}, ${restaurant.country}</div>
                    <div><strong>📧</strong> ${restaurant.email}</div>
                    <div><strong>📞</strong> ${restaurant.phone}</div>
                    <div><strong>👤</strong> Owner: ${restaurant.owner.name}</div>
                </div>
                
                <div style="display: flex; gap: 0.5rem;">
                    <a href="/restaurant/switch/${restaurant.id}" class="btn btn-primary" style="flex: 1; text-align: center; text-decoration: none;">
                        Open Dashboard
                    </a>
                    <button onclick="viewRestaurant(${restaurant.id})" class="btn btn-secondary">
                        Details
                    </button>
                </div>
            </div>
        </div>
    `).join('');
        }

        function getStatusClass(status) {
            const classes = {
                active: 'success',
                inactive: 'secondary',
                suspended: 'danger'
            };
            return classes[status] || 'secondary';
        }

        function applyFilters() {
            fetchRestaurants();
        }

        function openCreateModal() {
            document.getElementById('createModal').style.display = 'flex';
        }

        function closeCreateModal() {
            document.getElementById('createModal').style.display = 'none';
            document.getElementById('createRestaurantForm').reset();
        }

        function viewRestaurant(id) {
            window.location.href = `/restaurants/${id}/dashboard`;
        }

        // Form submission
        document.getElementById('createRestaurantForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);

            try {
                const response = await fetch('/api/restaurants', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + localStorage.getItem('token')
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();

                if (response.ok) {
                    alert('Restaurant created successfully!');
                    closeCreateModal();
                    fetchRestaurants();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('Error creating restaurant');
                console.error(error);
            }
        });

        // Search on enter
        document.getElementById('search').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                applyFilters();
            }
        });

        // Initial load
        fetchRestaurants();
    </script>
@endsection
