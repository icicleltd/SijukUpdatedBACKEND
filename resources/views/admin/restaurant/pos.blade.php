@extends('tyro-dashboard::layouts.admin')

@section('title', 'POS System - ' . $restaurant->name)

@section('breadcrumb')
    <a href="{{ route('tyro-dashboard.index') }}">Dashboard</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('restaurant.index') }}">Restaurants</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('admin.restaurant.details', $restaurant->id) }}">{{ $restaurant->name }}</a>
    <span class="breadcrumb-separator">/</span>
    <span>POS System</span>
@endsection

@section('content')
    @include('admin.restaurant._restaurant-selector')

    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Point of Sale</h1>
                <p class="page-description">{{ $restaurant->name }} - {{ now()->format('M d, Y H:i') }}</p>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 1.5rem;">
        <!-- Menu Section -->
        <div class="card">
            <div class="card-header">
                <div class="search-box" style="flex: 1;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" id="search-menu" class="form-input" placeholder="Search menu items..."
                        style="border: none;">
                </div>
            </div>

            <div class="card-body">
                <!-- Categories Tabs -->
                <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem; overflow-x: auto; padding-bottom: 0.5rem; flex-wrap: wrap;"
                    id="categories-tabs">
                    <button class="btn btn-primary btn-sm active-category" data-category="all" onclick="filterByCategory('all')">All Items</button>
                    <!-- Categories will be loaded dynamically -->
                </div>

                <!-- Menu Items Grid -->
                <div id="menu-items"
                    style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
                    <div style="grid-column: 1 / -1; text-align: center; padding: 2rem; color: var(--text-secondary);">
                        Loading menu...</div>
                </div>
            </div>
        </div>

        <!-- Order Panel -->
        <div class="card"
            style="position: sticky; top: 1rem; height: fit-content; max-height: calc(100vh - 2rem); display: flex; flex-direction: column;">
            <div class="card-header">
                <h3 class="card-title">Current Order</h3>
            </div>

            <div class="card-body" style="flex: 1; overflow-y: auto;">
                <div class="form-group">
                    <label class="form-label">Order Type</label>
                    <select id="order-type" class="form-select">
                        <option value="dine_in">Dine In</option>
                        <option value="takeaway">Takeaway</option>
                        <option value="delivery">Delivery</option>
                    </select>
                </div>

                <div class="form-group" id="table-section">
                    <label class="form-label">Table Number</label>
                    <select id="table-number" class="form-select">
                        <option value="">Select Table</option>
                        <!-- Tables will be loaded dynamically -->
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Customer Name (Optional)</label>
                    <input type="text" id="customer-name" class="form-input" placeholder="Enter customer name">
                </div>

                <div style="border-top: 1px solid var(--border-color); margin: 1rem 0; padding-top: 1rem;">
                    <h4 style="font-weight: 600; margin-bottom: 0.75rem;">Order Items</h4>
                    <div id="order-items" style="display: flex; flex-direction: column; gap: 0.75rem; min-height: 100px;">
                        <p style="color: var(--text-secondary); text-align: center; padding: 2rem 0;">No items added</p>
                    </div>
                </div>
            </div>

            <div style="border-top: 1px solid var(--border-color); padding: 1rem;">
                <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1rem;">
                    <div style="display: flex; justify-content: space-between;">
                        <span>Subtotal:</span>
                        <span id="subtotal">$0.00</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Tax (10%):</span>
                        <span id="tax">$0.00</span>
                    </div>
                    <div
                        style="display: flex; justify-content: space-between; font-size: 1.125rem; font-weight: 700; padding-top: 0.5rem; border-top: 1px solid var(--border-color);">
                        <span>Total:</span>
                        <span id="total">$0.00</span>
                    </div>
                </div>

                <div style="display: flex; gap: 0.5rem;">
                    <button onclick="clearOrder()" class="btn btn-secondary" style="flex: 1;">Clear</button>
                    <button onclick="placeOrder()" class="btn btn-primary" style="flex: 2;">Place Order</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .active-category {
            background: var(--primary) !important;
            color: white !important;
        }

        .menu-item-card {
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 0.75rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: var(--bg-card);
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
            position: relative;
        }

        .menu-item-card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            border-color: var(--primary);
            transform: translateY(-4px);
        }

        .menu-item-image-wrapper {
            position: relative;
            width: 100%;
            height: 140px;
            border-radius: var(--radius-md);
            overflow: hidden;
            margin-bottom: 0.75rem;
            background: var(--bg-secondary);
        }

        .menu-item-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .menu-item-calories {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            color: white;
            padding: 0.375rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .menu-item-time-badge {
            position: absolute;
            top: 0.5rem;
            left: 0.5rem;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            color: white;
            padding: 0.375rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .menu-item-quantity-badge {
            position: absolute;
            bottom: 0.5rem;
            right: 0.5rem;
            background: var(--primary);
            color: white;
            padding: 0.5rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .menu-item-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.25rem;
            margin-bottom: 0.5rem;
        }

        .menu-item-badge {
            font-size: 0.6875rem;
            padding: 0.2rem 0.4rem;
            border-radius: var(--radius-sm);
            font-weight: 500;
        }

        .badge-vegetarian {
            background: rgba(76, 175, 80, 0.15);
            color: #4caf50;
        }

        .badge-vegan {
            background: rgba(139, 195, 74, 0.15);
            color: #8bc34a;
        }

        .badge-featured {
            background: rgba(156, 39, 176, 0.15);
            color: #9c27b0;
        }

        .menu-item-title-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 0.5rem;
            margin-bottom: 0.375rem;
        }

        .menu-item-title {
            font-weight: 600;
            font-size: 0.9375rem;
            color: var(--text-primary);
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex: 1;
        }

        .menu-item-price-inline {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.0625rem;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .menu-item-description {
            font-size: 0.8125rem;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }


        .order-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem;
            background: var(--bg-secondary);
            border-radius: var(--radius-md);
        }
    </style>

    <script>
        const restaurantId = {{ $restaurant->id }};
        let currentOrder = [];
        let menuItems = [];
        let categories = [];
        let tables = [];

        // Load initial data
        async function loadData() {
            await Promise.all([
                loadCategories(),
                loadMenuItems(),
                loadTables()
            ]);
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadData();
        });

        async function loadCategories() {
            try {
                const response = await fetch(`/api/restaurants/${restaurantId}/pos/menu`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    credentials: 'same-origin'
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                categories = await response.json();

                // Handle if categories is paginated
                if (categories.data) {
                    categories = categories.data;
                }

                const container = document.getElementById('categories-tabs');
                
                // Get "All Items" button text before clearing
                const existingAllButton = container.querySelector('[data-category="all"]');
                const allButtonText = existingAllButton ? existingAllButton.textContent.split(' (')[0] : 'All Items';
                
                // Clear existing category buttons
                container.innerHTML = '';
                
                // Calculate total items count for "All Items"
                let totalItemsCount = 0;
                if (categories && categories.length > 0) {
                    categories.forEach(cat => {
                        if (cat.food_items && Array.isArray(cat.food_items)) {
                            totalItemsCount += cat.food_items.length;
                        }
                    });
                }
                
                // Recreate "All Items" button with count
                const allBtn = document.createElement('button');
                allBtn.className = 'btn btn-primary btn-sm active-category';
                allBtn.textContent = `${allButtonText} (${totalItemsCount})`;
                allBtn.dataset.category = 'all';
                allBtn.onclick = () => filterByCategory('all');
                container.appendChild(allBtn);

                // Add category buttons (deduplicate by ID)
                const addedIds = new Set();
                
                if (categories && categories.length > 0) {
                    categories.forEach(cat => {
                        // Skip if we've already added this category
                        if (addedIds.has(cat.id)) {
                            return;
                        }
                        addedIds.add(cat.id);
                        
                        // Get item count for this category
                        const itemCount = cat.food_items && Array.isArray(cat.food_items) ? cat.food_items.length : 0;
                        
                        const btn = document.createElement('button');
                        btn.className = 'btn btn-secondary btn-sm';
                        btn.textContent = `${cat.name} (${itemCount})`;
                        btn.dataset.category = cat.id;
                        btn.onclick = () => filterByCategory(cat.id);
                        container.appendChild(btn);
                    });
                } else {
                    console.warn('No categories found');
                }
            } catch (error) {
                console.error('Error loading categories:', error);
                const container = document.getElementById('categories-tabs');
                if (container) {
                    container.innerHTML = '<div class="text-secondary">Failed to load categories</div>';
                }
            }
        }

        async function loadMenuItems() {
            try {
                const response = await fetch(`/api/restaurants/${restaurantId}/food-items?available=1`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    credentials: 'same-origin'
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                // Handle paginated response or direct array
                menuItems = Array.isArray(data) ? data : (data.data || []);

                // If we have categories loaded, use items from categories instead
                if (categories && categories.length > 0) {
                    const allItems = [];
                    categories.forEach(cat => {
                        if (cat.food_items && Array.isArray(cat.food_items)) {
                            allItems.push(...cat.food_items);
                        }
                    });
                    if (allItems.length > 0) {
                        menuItems = allItems;
                    }
                }

                displayMenuItems(menuItems);
            } catch (error) {
                console.error('Error loading menu items:', error);
                const container = document.getElementById('menu-items');
                if (container) {
                    container.innerHTML = '<div class="text-center text-secondary" style="padding: 2rem;">Failed to load menu items. Please check console for details.</div>';
                }
            }
        }

        async function loadTables() {
            try {
                const response = await fetch(`/api/restaurants/${restaurantId}/tables?available=1`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    credentials: 'same-origin'
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                tables = Array.isArray(data) ? data : (data.data || []);

                const select = document.getElementById('table-number');
                if (select) {
                    select.innerHTML = '<option value="">Select Table</option>';
                    if (Array.isArray(tables)) {
                        tables.forEach(table => {
                            const option = document.createElement('option');
                            option.value = table.id;
                            option.textContent = `Table ${table.table_number} (${table.capacity} seats)`;
                            select.appendChild(option);
                        });
                    }
                }
            } catch (error) {
                console.error('Error loading tables:', error);
            }
        }

        function displayMenuItems(items) {
            const container = document.getElementById('menu-items');

            if (!container) {
                console.error('Menu items container not found');
                return;
            }

            if (!items || items.length === 0) {
                container.innerHTML =
                    '<div style="grid-column: 1 / -1; text-align: center; padding: 2rem; color: var(--text-secondary);">No items found</div>';
                return;
            }

            container.innerHTML = items.map(item => {
                // Get image URL - prefer image_url (from accessor) or fallback to image
                let imageSrc = null;
                if (item.image_url) {
                    imageSrc = item.image_url;
                } else if (item.image) {
                    // If image doesn't start with http, it's a storage path
                    imageSrc = item.image.startsWith('http') ? item.image : `/storage/${item.image}`;
                }
                
                // Check if item is already in current order
                const orderItem = currentOrder.find(i => i.id === item.id);
                const quantity = orderItem ? orderItem.quantity : 0;
                
                // Build badges (only vegetarian, vegan, featured - no availability)
                const badges = [];
                if (item.is_vegetarian) badges.push('<span class="menu-item-badge badge-vegetarian">🥗</span>');
                if (item.is_vegan) badges.push('<span class="menu-item-badge badge-vegan">🌱</span>');
                if (item.is_featured) badges.push('<span class="menu-item-badge badge-featured">⭐</span>');
                
                return `
                    <div class="menu-item-card" onclick="addToOrder(${item.id})">
                        <div class="menu-item-image-wrapper">
                            ${imageSrc ? 
                                `<img src="${imageSrc}" alt="${item.name}" class="menu-item-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                 <div style="display: none; width: 100%; height: 100%; align-items: center; justify-content: center; color: var(--text-secondary);">No Image</div>` 
                                : '<div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: var(--text-secondary);">No Image</div>'
                            }
                            ${item.preparation_time ? `<div class="menu-item-time-badge">⏱️ ${item.preparation_time} min</div>` : ''}
                            ${item.calories ? `<div class="menu-item-calories">🔥 ${item.calories} cal</div>` : ''}
                            ${quantity > 0 ? `<div class="menu-item-quantity-badge">${quantity}</div>` : ''}
                        </div>
                        <div class="menu-item-title-row">
                            <h4 class="menu-item-title">${item.name}</h4>
                            <span class="menu-item-price-inline">$${parseFloat(item.price).toFixed(2)}</span>
                        </div>
                        ${item.description ? `<div class="menu-item-description" title="${item.description}">${item.description}</div>` : ''}
                        ${badges.length > 0 ? `<div class="menu-item-badges">${badges.join('')}</div>` : ''}
                    </div>
                `;
            }).join('');
        }

        function updateCategoryCounts() {
            const container = document.getElementById('categories-tabs');
            if (!container) return;
            
            const buttons = container.querySelectorAll('button');
            buttons.forEach(btn => {
                const categoryId = btn.dataset.category;
                if (categoryId === 'all') {
                    // Count all items
                    let totalCount = 0;
                    if (categories && Array.isArray(categories)) {
                        categories.forEach(cat => {
                            if (cat.food_items && Array.isArray(cat.food_items)) {
                                totalCount += cat.food_items.length;
                            }
                        });
                    }
                    const name = btn.textContent.split(' (')[0];
                    btn.textContent = `${name} (${totalCount})`;
                } else {
                    // Count items in specific category
                    const categoryIdNum = parseInt(categoryId);
                    const category = categories.find(cat => cat.id === categoryIdNum);
                    if (category) {
                        const count = category.food_items && Array.isArray(category.food_items) ? category.food_items.length : 0;
                        const name = btn.textContent.split(' (')[0];
                        btn.textContent = `${name} (${count})`;
                    }
                }
            });
        }

        function filterByCategory(categoryId) {
            const buttons = document.querySelectorAll('#categories-tabs button');
            const categoryIdStr = String(categoryId);
            
            buttons.forEach(btn => {
                const btnCategoryId = String(btn.dataset.category);
                if (btnCategoryId === categoryIdStr) {
                    btn.className = 'btn btn-primary btn-sm active-category';
                } else {
                    btn.className = 'btn btn-secondary btn-sm';
                }
            });

            if (categoryId === 'all' || categoryIdStr === 'all') {
                // Get all items from all categories
                const allItems = [];
                if (categories && Array.isArray(categories)) {
                    categories.forEach(cat => {
                        if (cat.food_items && Array.isArray(cat.food_items)) {
                            allItems.push(...cat.food_items);
                        }
                    });
                }
                // Fallback to menuItems if no items found in categories
                displayMenuItems(allItems.length > 0 ? allItems : menuItems);
            } else {
                // Find category and display its items
                const categoryIdNum = parseInt(categoryId);
                const category = categories.find(cat => cat.id === categoryIdNum);
                if (category && category.food_items && Array.isArray(category.food_items)) {
                    displayMenuItems(category.food_items);
                } else {
                    // Fallback to filtering menuItems array
                    const filtered = Array.isArray(menuItems) ? menuItems.filter(item => item.category_id === categoryIdNum) : [];
                    displayMenuItems(filtered);
                }
            }
            
            // Update category counts after filtering
            updateCategoryCounts();
        }

        function addToOrder(itemId) {
            let item = menuItems.find(i => i.id === itemId);
            if (!item) {
                // Try to find in categories
                if (categories && Array.isArray(categories)) {
                    for (const cat of categories) {
                        const foundItem = cat.food_items?.find(i => i.id === itemId);
                        if (foundItem) {
                            item = foundItem;
                            break;
                        }
                    }
                }
            }
            if (!item) return;

            const existingItem = currentOrder.find(i => i.id === itemId);
            if (existingItem) {
                existingItem.quantity++;
            } else {
                currentOrder.push({
                    ...item,
                    quantity: 1
                });
            }

            updateOrderDisplay();
            // Refresh menu items display to show updated quantity
            const currentCategory = document.querySelector('#categories-tabs .active-category');
            if (currentCategory) {
                filterByCategory(currentCategory.dataset.category);
            } else {
                displayMenuItems(menuItems);
            }
        }

        function removeFromOrder(itemId) {
            currentOrder = currentOrder.filter(item => item.id !== itemId);
            updateOrderDisplay();
            // Refresh menu items display to remove quantity badge
            const currentCategory = document.querySelector('#categories-tabs .active-category');
            if (currentCategory) {
                filterByCategory(currentCategory.dataset.category);
            } else {
                displayMenuItems(menuItems);
            }
        }

        function updateQuantity(itemId, change) {
            const item = currentOrder.find(i => i.id === itemId);
            if (!item) return;

            item.quantity += change;
            if (item.quantity <= 0) {
                removeFromOrder(itemId);
            } else {
                updateOrderDisplay();
                // Refresh menu items display to show updated quantity
                const currentCategory = document.querySelector('#categories-tabs .active-category');
                if (currentCategory) {
                    filterByCategory(currentCategory.dataset.category);
                } else {
                    displayMenuItems(menuItems);
                }
            }
        }

        function updateOrderDisplay() {
            const container = document.getElementById('order-items');

            if (currentOrder.length === 0) {
                container.innerHTML =
                    '<p style="color: var(--text-secondary); text-align: center; padding: 2rem 0;">No items added</p>';
                document.getElementById('subtotal').textContent = '$0.00';
                document.getElementById('tax').textContent = '$0.00';
                document.getElementById('total').textContent = '$0.00';
                return;
            }

            container.innerHTML = currentOrder.map(item => `
                <div class="order-item">
                    <div style="flex: 1;">
                        <div style="font-weight: 500; font-size: 0.9375rem;">${item.name}</div>
                        <div style="color: var(--text-secondary); font-size: 0.875rem;">$${parseFloat(item.price).toFixed(2)}</div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <button onclick="updateQuantity(${item.id}, -1)" class="btn btn-sm btn-ghost" style="padding: 0.25rem 0.5rem;">-</button>
                        <span style="font-weight: 600; min-width: 20px; text-align: center;">${item.quantity}</span>
                        <button onclick="updateQuantity(${item.id}, 1)" class="btn btn-sm btn-ghost" style="padding: 0.25rem 0.5rem;">+</button>
                        <button onclick="removeFromOrder(${item.id})" class="btn btn-sm btn-ghost" style="padding: 0.25rem 0.5rem; color: var(--danger);">×</button>
                    </div>
                </div>
            `).join('');

            const subtotal = currentOrder.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = subtotal * 0.1;
            const total = subtotal + tax;

            document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
            document.getElementById('tax').textContent = '$' + tax.toFixed(2);
            document.getElementById('total').textContent = '$' + total.toFixed(2);
        }

        function clearOrder() {
            if (currentOrder.length > 0 && !confirm('Are you sure you want to clear the order?')) {
                return;
            }
            currentOrder = [];
            updateOrderDisplay();
        }

        async function placeOrder() {
            if (currentOrder.length === 0) {
                alert('Please add items to the order');
                return;
            }

            const orderType = document.getElementById('order-type').value;
            const tableId = document.getElementById('table-number').value;
            const customerName = document.getElementById('customer-name').value;

            if (orderType === 'dine_in' && !tableId) {
                alert('Please select a table for dine-in orders');
                return;
            }

            const orderData = {
                restaurant_id: restaurantId,
                order_type: orderType,
                table_id: tableId || null,
                customer_name: customerName || null,
                items: currentOrder.map(item => ({
                    food_item_id: item.id,
                    quantity: item.quantity,
                    unit_price: item.price
                }))
            };

            try {
                const response = await fetch(`/api/restaurants/${restaurantId}/orders`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify(orderData)
                });

                if (response.ok) {
                    const result = await response.json();
                    alert('Order placed successfully! Order #' + result.order.order_number);
                    currentOrder = [];
                    updateOrderDisplay();
                    document.getElementById('customer-name').value = '';
                    if (orderType === 'dine_in') {
                        await loadTables();
                    }
                } else {
                    const error = await response.json();
                    alert('Error: ' + (error.message || 'Failed to place order'));
                }
            } catch (error) {
                console.error('Error placing order:', error);
                alert('Error placing order');
            }
        }

        // Order type change handler
        document.getElementById('order-type').addEventListener('change', (e) => {
            const tableSection = document.getElementById('table-section');
            tableSection.style.display = e.target.value === 'dine_in' ? 'block' : 'none';
        });

        // Search functionality
        document.getElementById('search-menu').addEventListener('input', (e) => {
            const search = e.target.value.toLowerCase();
            const filtered = menuItems.filter(item =>
                item.name.toLowerCase().includes(search) ||
                (item.description && item.description.toLowerCase().includes(search))
            );
            displayMenuItems(filtered);
        });
    </script>
@endsection
