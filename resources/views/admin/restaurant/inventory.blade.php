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
            <button class="btn btn-primary" onclick="openCreateModal()">Add Item</button>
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
                                <div style="display: flex; gap: 0.5rem;">
                                    <button class="btn btn-sm btn-ghost" onclick="openEditModal({{ $item->id }})">Edit</button>
                                    <button class="btn btn-sm btn-ghost" onclick="openAdjustModal({{ $item->id }})">Adjust</button>
                                    <form action="{{ route('admin.restaurant.inventory.destroy', [$restaurant->id, $item->id]) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this item?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-ghost text-danger">Delete</button>
                                    </form>
                                </div>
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

    <!-- Create/Edit Modal -->
    <div class="modal-overlay" id="inventoryModal">
        <div class="modal" style="max-width: 700px;">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Add Inventory Item</h3>
                <button type="button" class="modal-close" onclick="closeModal('inventoryModal')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="inventoryForm" method="POST">
                @csrf
                <input type="hidden" id="formMethod" name="_method" value="POST">
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="form-group">
                        <label for="supplier_id" class="form-label">Supplier</label>
                        <div style="display: flex; gap: 0.5rem;">
                            <select name="supplier_id" id="supplier_id" class="form-input" style="flex: 1;">
                                <option value="">No Supplier</option>
                                @php
                                    $suppliersDropdown = $restaurant->suppliers()->orderBy('name')->get();
                                @endphp
                                @foreach($suppliersDropdown as $supplier)
                                    <option value="{{ $supplier->id }}" {{ !$supplier->is_active ? 'style="color: #999;"' : '' }}>
                                        {{ $supplier->name }}{{ !$supplier->is_active ? ' (Inactive)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-secondary" onclick="openSupplierModal()" style="white-space: nowrap;">Manage</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="name" class="form-label">Item Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-input" required maxlength="255">
                    </div>

                    <div class="form-group">
                        <label for="sku" class="form-label">SKU</label>
                        <input type="text" name="sku" id="sku" class="form-input" maxlength="255">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="unit" class="form-label">Unit <span class="text-danger">*</span></label>
                            <input type="text" name="unit" id="unit" class="form-input" required maxlength="50" placeholder="kg, liter, piece, etc.">
                        </div>

                        <div class="form-group">
                            <label for="current_quantity" class="form-label">Current Stock <span class="text-danger">*</span></label>
                            <input type="number" name="current_quantity" id="current_quantity" class="form-input" step="0.01" min="0" required>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="reorder_level" class="form-label">Reorder Level <span class="text-danger">*</span></label>
                            <input type="number" name="reorder_level" id="reorder_level" class="form-input" step="0.01" min="0" required>
                        </div>

                        <div class="form-group">
                            <label for="maximum_stock" class="form-label">Maximum Stock</label>
                            <input type="number" name="maximum_stock" id="maximum_stock" class="form-input" step="0.01" min="0">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="unit_cost" class="form-label">Unit Cost <span class="text-danger">*</span></label>
                            <input type="number" name="unit_cost" id="unit_cost" class="form-input" step="0.01" min="0" required>
                        </div>

                        <div class="form-group">
                            <label for="expiry_date" class="form-label">Expiry Date</label>
                            <input type="date" name="expiry_date" id="expiry_date" class="form-input">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" name="location" id="location" class="form-input" maxlength="255">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('inventoryModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Adjust Stock Modal -->
    <div class="modal-overlay" id="adjustStockModal">
        <div class="modal" style="max-width: 500px;">
            <div class="modal-header">
                <h3 class="modal-title">Adjust Stock</h3>
                <button type="button" class="modal-close" onclick="closeModal('adjustStockModal')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="adjustStockForm" method="POST">
                @csrf
                <input type="hidden" id="adjustItemId" name="id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="adjustType" class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="type" id="adjustType" class="form-input" required>
                            <option value="in">Stock In</option>
                            <option value="out">Stock Out</option>
                            <option value="adjustment">Adjustment</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="adjustQuantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" id="adjustQuantity" class="form-input" step="0.01" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="reason" class="form-label">Reason</label>
                        <textarea name="reason" id="reason" class="form-textarea" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="reference" class="form-label">Reference</label>
                        <input type="text" name="reference" id="reference" class="form-input" maxlength="255">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('adjustStockModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Adjust</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Supplier Management Modal -->
    <div class="modal-overlay" id="supplierModal">
        <div class="modal" style="max-width: 600px;">
            <div class="modal-header">
                <h3 class="modal-title" id="supplierModalTitle">Manage Suppliers</h3>
                <button type="button" class="modal-close" onclick="closeModal('supplierModal')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <div style="margin-bottom: 1.5rem;">
                    <button type="button" class="btn btn-primary" onclick="openCreateSupplierModal()" style="width: 100%;">+ Add New Supplier</button>
                </div>
                <div id="suppliersList">
                    @php
                        $suppliersList = $restaurant->suppliers()->orderBy('name')->get();
                    @endphp
                    @foreach($suppliersList as $supplier)
                        <div class="card" style="margin-bottom: 0.75rem; padding: 1rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <div style="font-weight: 500;">{{ $supplier->name }}</div>
                                    @if($supplier->contact_person)
                                        <div class="text-secondary" style="font-size: 0.875rem; margin-top: 0.25rem;">Contact: {{ $supplier->contact_person }}</div>
                                    @endif
                                    <div style="font-size: 0.75rem; color: var(--muted-foreground); margin-top: 0.25rem;">
                                        {{ $supplier->phone }}
                                        @if($supplier->email)
                                            <span style="margin-left: 0.5rem;">• {{ $supplier->email }}</span>
                                        @endif
                                        <span class="badge badge-{{ $supplier->is_active ? 'success' : 'danger' }}" style="margin-left: 0.5rem;">
                                            {{ $supplier->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--muted-foreground); margin-top: 0.25rem;">
                                        {{ $supplier->inventoryItems()->count() }} inventory items
                                    </div>
                                </div>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button type="button" class="btn btn-sm btn-ghost" onclick="openEditSupplierModal({{ $supplier->id }})">Edit</button>
                                    @if($supplier->inventoryItems()->count() === 0)
                                        <form action="{{ route('admin.restaurant.suppliers.destroy', [$restaurant->id, $supplier->id]) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this supplier?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-ghost text-danger">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                    @if($suppliersList->count() === 0)
                        <p class="text-center text-secondary" style="padding: 2rem;">No suppliers found. Create one to get started.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Create/Edit Supplier Modal -->
    <div class="modal-overlay" id="supplierFormModal">
        <div class="modal" style="max-width: 500px;">
            <div class="modal-header">
                <h3 class="modal-title" id="supplierFormTitle">Add Supplier</h3>
                <button type="button" class="modal-close" onclick="closeModal('supplierFormModal')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="supplierForm" method="POST">
                @csrf
                <input type="hidden" id="supplierFormMethod" name="_method" value="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="supplier_name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="supplier_name" class="form-input" required maxlength="255">
                    </div>

                    <div class="form-group">
                        <label for="supplier_contact_person" class="form-label">Contact Person</label>
                        <input type="text" name="contact_person" id="supplier_contact_person" class="form-input" maxlength="255">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="supplier_phone" class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="supplier_phone" class="form-input" required maxlength="20">
                        </div>

                        <div class="form-group">
                            <label for="supplier_email" class="form-label">Email</label>
                            <input type="email" name="email" id="supplier_email" class="form-input" maxlength="255">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="supplier_address" class="form-label">Address</label>
                        <textarea name="address" id="supplier_address" class="form-textarea" rows="2"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="supplier_notes" class="form-label">Notes</label>
                        <textarea name="notes" id="supplier_notes" class="form-textarea" rows="3"></textarea>
                    </div>

                    <label class="form-checkbox">
                        <input type="checkbox" name="is_active" id="supplier_is_active" value="1" checked>
                        <span>Active</span>
                    </label>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('supplierFormModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function loadSuppliers() {
            fetch(`/api/restaurants/{{ $restaurant->id }}/suppliers`)
                .then(response => response.json())
                .then(data => {
                    const select = document.getElementById('supplier_id');
                    const currentValue = select.value;
                    select.innerHTML = '<option value="">No Supplier</option>';
                    (data.data || data).forEach(supplier => {
                        const option = document.createElement('option');
                        option.value = supplier.id;
                        option.textContent = supplier.name + (supplier.is_active ? '' : ' (Inactive)');
                        if (!supplier.is_active) {
                            option.style.color = '#999';
                        }
                        select.appendChild(option);
                    });
                    if (currentValue) {
                        select.value = currentValue;
                    }
                });
        }

        function openCreateModal() {
            document.getElementById('modalTitle').textContent = 'Add Inventory Item';
            document.getElementById('inventoryForm').action = '{{ route("admin.restaurant.inventory.store", $restaurant->id) }}';
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('inventoryForm').reset();
            loadSuppliers();
            openModal('inventoryModal');
        }

        function openSupplierModal() {
            openModal('supplierModal');
        }

        function openCreateSupplierModal() {
            document.getElementById('supplierFormTitle').textContent = 'Add Supplier';
            document.getElementById('supplierForm').action = '{{ route("admin.restaurant.suppliers.store", $restaurant->id) }}';
            document.getElementById('supplierFormMethod').value = 'POST';
            document.getElementById('supplierForm').reset();
            document.getElementById('supplier_is_active').checked = true;
            closeModal('supplierModal');
            openModal('supplierFormModal');
        }

        function openEditSupplierModal(supplierId) {
            fetch(`/api/restaurants/{{ $restaurant->id }}/suppliers/${supplierId}`)
                .then(response => response.json())
                .then(supplier => {
                    document.getElementById('supplierFormTitle').textContent = 'Edit Supplier';
                    document.getElementById('supplierForm').action = `{{ route('admin.restaurant.suppliers.update', [$restaurant->id, ':id']) }}`.replace(':id', supplierId);
                    document.getElementById('supplierFormMethod').value = 'PUT';

                    document.getElementById('supplier_name').value = supplier.name || '';
                    document.getElementById('supplier_contact_person').value = supplier.contact_person || '';
                    document.getElementById('supplier_phone').value = supplier.phone || '';
                    document.getElementById('supplier_email').value = supplier.email || '';
                    document.getElementById('supplier_address').value = supplier.address || '';
                    document.getElementById('supplier_notes').value = supplier.notes || '';
                    document.getElementById('supplier_is_active').checked = supplier.is_active ?? true;

                    closeModal('supplierModal');
                    openModal('supplierFormModal');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load supplier details');
                });
        }

        // Reload suppliers after form submission
        document.getElementById('supplierForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const method = document.getElementById('supplierFormMethod').value;
            const action = this.action;

            // Add _method field for Laravel method spoofing
            if (method === 'PUT') {
                formData.append('_method', 'PUT');
            }

            fetch(action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: formData
            })
            .then(response => {
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    return response.text().then(text => {
                        console.error('Non-JSON response:', text.substring(0, 500));
                        throw new Error('Server returned non-JSON response. Please check the form fields and try again.');
                    });
                }

                return response.json().then(data => {
                    if (!response.ok) {
                        // Handle validation errors
                        if (data.errors) {
                            const errorMessages = Object.values(data.errors).flat().join('\n');
                            throw new Error(errorMessages || data.message || 'Validation failed');
                        }
                        throw new Error(data.message || 'Request failed');
                    }
                    return data;
                });
            })
            .then(data => {
                closeModal('supplierFormModal');
                loadSuppliers();
                // Show success message
                if (data.message) {
                    alert(data.message);
                }
                location.reload(); // Reload to show updated suppliers list
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to save supplier: ' + (error.message || 'Unknown error'));
            });
        });

        function openEditModal(itemId) {
            fetch(`/api/restaurants/{{ $restaurant->id }}/inventory/${itemId}`)
                .then(response => response.json())
                .then(item => {
                    document.getElementById('modalTitle').textContent = 'Edit Inventory Item';
                    document.getElementById('inventoryForm').action = `{{ route('admin.restaurant.inventory.update', [$restaurant->id, ':id']) }}`.replace(':id', itemId);
                    document.getElementById('formMethod').value = 'PUT';

                    document.getElementById('supplier_id').value = item.supplier_id || '';
                    document.getElementById('name').value = item.name || '';
                    document.getElementById('sku').value = item.sku || '';
                    document.getElementById('unit').value = item.unit || '';
                    document.getElementById('current_quantity').value = item.current_stock || item.current_quantity || '';
                    document.getElementById('reorder_level').value = item.minimum_stock || item.reorder_level || '';
                    document.getElementById('maximum_stock').value = item.maximum_stock || '';
                    document.getElementById('unit_cost').value = item.unit_price || item.unit_cost || '';
                    document.getElementById('expiry_date').value = item.expiry_date || '';
                    document.getElementById('location').value = item.location || '';

                    openModal('inventoryModal');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load item details');
                });
        }

        function openAdjustModal(itemId) {
            document.getElementById('adjustItemId').value = itemId;
            document.getElementById('adjustStockForm').action = `/api/restaurants/{{ $restaurant->id }}/inventory/${itemId}/adjust`;
            document.getElementById('adjustStockForm').reset();
            openModal('adjustStockModal');
        }

        // Handle adjust stock form submission
        document.getElementById('adjustStockForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const itemId = document.getElementById('adjustItemId').value;

            fetch(`/api/restaurants/{{ $restaurant->id }}/inventory/${itemId}/adjust`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + (localStorage.getItem('api_token') || ''),
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => Promise.reject(err));
                }
                return response.json();
            })
            .then(data => {
                closeModal('adjustStockModal');
                location.reload();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to adjust stock: ' + (error.message || 'Unknown error'));
            });
        });
    </script>
    @endpush
@endsection
