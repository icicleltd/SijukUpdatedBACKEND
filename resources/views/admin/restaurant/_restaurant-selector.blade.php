@php
    $restaurants = \App\Models\Restaurant::orderBy('name')->get();
    $currentRoute = request()->route()->getName();
    $routeParams = request()->route()->parameters();
@endphp

<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-body">
        <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
            <label style="font-weight: 500; white-space: nowrap;">Select Restaurant:</label>
            <select id="restaurant-selector" class="form-select" style="min-width: 250px; flex: 1; max-width: 400px;" onchange="switchRestaurant(this.value)">
                @foreach($restaurants as $r)
                    <option value="{{ $r->id }}" {{ ($restaurant->id ?? null) == $r->id ? 'selected' : '' }}>
                        {{ $r->name }}
                    </option>
                @endforeach
            </select>
            <a href="{{ route('restaurant.index') }}" class="btn btn-sm btn-ghost">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                All Restaurants
            </a>
        </div>
    </div>
</div>

<script>
    function switchRestaurant(restaurantId) {
        const currentRoute = '{{ $currentRoute }}';
        const routeMap = {
            'admin.restaurant.pos': 'admin.restaurant.pos',
            'admin.restaurant.orders': 'admin.restaurant.orders',
            'admin.restaurant.menu-items': 'admin.restaurant.menu-items',
            'admin.restaurant.inventory': 'admin.restaurant.inventory',
            'admin.restaurant.bookings': 'admin.restaurant.bookings',
            'admin.restaurant.staff': 'admin.restaurant.staff',
        };
        
        if (routeMap[currentRoute]) {
            const routeName = currentRoute.split('.').pop();
            const url = `/admin/restaurant/${restaurantId}/${routeName}`;
            window.location.href = url;
        }
    }
</script>
