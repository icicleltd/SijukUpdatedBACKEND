@extends('tyro-dashboard::layouts.admin')

@php
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
@endphp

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
            <button class="btn btn-primary" onclick="openCreateModal()">Add Item</button>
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
                                    @if(str_starts_with($item->image, 'http'))
                                        <img src="{{ $item->image }}" alt="{{ $item->name }}" style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">
                                    @else
                                        <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}" style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">
                                    @endif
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
                                <div style="display: flex; gap: 0.5rem;">
                                    <button class="btn btn-sm btn-ghost" onclick="openEditModal({{ $item->id }})">Edit</button>
                                    <form action="{{ route('admin.restaurant.menu-items.destroy', [$restaurant->id, $item->id]) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this item?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-ghost text-danger">Delete</button>
                                    </form>
                                </div>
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

    <!-- Create/Edit Modal -->
    <div class="modal-overlay" id="foodItemModal">
        <div class="modal" style="max-width: 700px;">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Add Food Item</h3>
                <button type="button" class="modal-close" onclick="closeModal('foodItemModal')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="foodItemForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="formMethod" name="_method" value="POST">
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="form-group">
                        <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                        <div style="display: flex; gap: 0.5rem;">
                            <select name="category_id" id="category_id" class="form-input" required style="flex: 1;">
                                <option value="">Select Category</option>
                                @php
                                    $categoriesDropdown = $restaurant->foodCategories()->orderBy('sort_order')->get();
                                @endphp
                                @foreach($categoriesDropdown as $category)
                                    <option value="{{ $category->id }}" {{ !$category->is_active ? 'style="color: #999;"' : '' }}>
                                        {{ $category->name }}{{ !$category->is_active ? ' (Inactive)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-secondary" onclick="openCategoryModal()" style="white-space: nowrap;">Manage</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-input" required maxlength="255">
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-textarea" rows="3"></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="price" class="form-input" step="0.01" min="0" required>
                        </div>

                        <div class="form-group">
                            <label for="cost_price" class="form-label">Cost Price</label>
                            <input type="number" name="cost_price" id="cost_price" class="form-input" step="0.01" min="0">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="preparation_time" class="form-label">Preparation Time (minutes)</label>
                            <input type="number" name="preparation_time" id="preparation_time" class="form-input" min="0">
                        </div>

                        <div class="form-group">
                            <label for="calories" class="form-label">Calories</label>
                            <input type="number" name="calories" id="calories" class="form-input" min="0">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="spice_level" class="form-label">Spice Level</label>
                        <select name="spice_level" id="spice_level" class="form-input">
                            <option value="">None</option>
                            <option value="none">None</option>
                            <option value="mild">Mild</option>
                            <option value="medium">Medium</option>
                            <option value="hot">Hot</option>
                            <option value="extra_hot">Extra Hot</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" name="image" id="image" class="form-input" accept="image/*">
                        <small class="text-secondary">Or provide an image URL below</small>
                    </div>

                    <div class="form-group">
                        <label for="image_url" class="form-label">Image URL</label>
                        <input type="url" name="image_url" id="image_url" class="form-input">
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-top: 1rem;">
                        <label class="form-checkbox">
                            <input type="checkbox" name="is_available" id="is_available" value="1" checked>
                            <span>Available</span>
                        </label>

                        <label class="form-checkbox">
                            <input type="checkbox" name="is_featured" id="is_featured" value="1">
                            <span>Featured</span>
                        </label>

                        <label class="form-checkbox">
                            <input type="checkbox" name="is_vegetarian" id="is_vegetarian" value="1">
                            <span>Vegetarian</span>
                        </label>

                        <label class="form-checkbox">
                            <input type="checkbox" name="is_vegan" id="is_vegan" value="1">
                            <span>Vegan</span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('foodItemModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Category Management Modal -->
    <div class="modal-overlay" id="categoryModal">
        <div class="modal" style="max-width: 600px;">
            <div class="modal-header">
                <h3 class="modal-title" id="categoryModalTitle">Manage Categories</h3>
                <button type="button" class="modal-close" onclick="closeModal('categoryModal')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <div style="margin-bottom: 1.5rem;">
                    <button type="button" class="btn btn-primary" onclick="openCreateCategoryModal()" style="width: 100%;">+ Add New Category</button>
                </div>
                <div id="categoriesList">
                    @php
                        $categoriesList = $restaurant->foodCategories()->orderBy('sort_order')->get();
                    @endphp
                    @foreach($categoriesList as $category)
                        <div class="card" style="margin-bottom: 0.75rem; padding: 1rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <div style="font-weight: 500;">{{ $category->name }}</div>
                                    @if($category->description)
                                        <div class="text-secondary" style="font-size: 0.875rem; margin-top: 0.25rem;">{{ Str::limit($category->description, 50) }}</div>
                                    @endif
                                    <div style="font-size: 0.75rem; color: var(--muted-foreground); margin-top: 0.25rem;">
                                        {{ $category->foodItems()->count() }} items
                                        <span class="badge badge-{{ $category->is_active ? 'success' : 'danger' }}" style="margin-left: 0.5rem;">
                                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                </div>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button type="button" class="btn btn-sm btn-ghost" onclick="openEditCategoryModal({{ $category->id }})">Edit</button>
                                    @if($category->foodItems()->count() === 0)
                                        <form action="{{ route('admin.restaurant.categories.destroy', [$restaurant->id, $category->id]) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-ghost text-danger">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                    @if($categoriesList->count() === 0)
                        <p class="text-center text-secondary" style="padding: 2rem;">No categories found. Create one to get started.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Create/Edit Category Modal -->
    <div class="modal-overlay" id="categoryFormModal">
        <div class="modal" style="max-width: 500px;">
            <div class="modal-header">
                <h3 class="modal-title" id="categoryFormTitle">Add Category</h3>
                <button type="button" class="modal-close" onclick="closeModal('categoryFormModal')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="categoryForm" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="categoryFormMethod" name="_method" value="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="category_name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="category_name" class="form-input" required maxlength="255">
                    </div>

                    <div class="form-group">
                        <label for="category_description" class="form-label">Description</label>
                        <textarea name="description" id="category_description" class="form-textarea" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="category_image" class="form-label">Image</label>
                        <input type="file" name="image" id="category_image" class="form-input" accept="image/*">
                        <small class="text-secondary">Or provide an image URL below</small>
                    </div>

                    <div class="form-group">
                        <label for="category_image_url" class="form-label">Image URL</label>
                        <input type="url" name="image_url" id="category_image_url" class="form-input">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="category_sort_order" class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" id="category_sort_order" class="form-input" min="0" value="0">
                        </div>

                        <label class="form-checkbox" style="display: flex; align-items: center; margin-top: 1.75rem;">
                            <input type="checkbox" name="is_active" id="category_is_active" value="1" checked>
                            <span>Active</span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('categoryFormModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openCreateModal() {
            document.getElementById('modalTitle').textContent = 'Add Food Item';
            document.getElementById('foodItemForm').action = '{{ route("admin.restaurant.menu-items.store", $restaurant->id) }}';
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('foodItemForm').reset();
            document.getElementById('is_available').checked = true;
            loadCategories();
            openModal('foodItemModal');
        }

        function loadCategories() {
            fetch(`/api/restaurants/{{ $restaurant->id }}/categories`)
                .then(response => response.json())
                .then(data => {
                    const select = document.getElementById('category_id');
                    const currentValue = select.value;
                    select.innerHTML = '<option value="">Select Category</option>';
                    data.data.forEach(category => {
                        const option = document.createElement('option');
                        option.value = category.id;
                        option.textContent = category.name + (category.is_active ? '' : ' (Inactive)');
                        if (!category.is_active) {
                            option.style.color = '#999';
                        }
                        select.appendChild(option);
                    });
                    if (currentValue) {
                        select.value = currentValue;
                    }
                });
        }

        function openCategoryModal() {
            openModal('categoryModal');
        }

        function openCreateCategoryModal() {
            document.getElementById('categoryFormTitle').textContent = 'Add Category';
            document.getElementById('categoryForm').action = '{{ route("admin.restaurant.categories.store", $restaurant->id) }}';
            document.getElementById('categoryFormMethod').value = 'POST';
            document.getElementById('categoryForm').reset();
            document.getElementById('category_is_active').checked = true;
            document.getElementById('category_sort_order').value = '0';
            closeModal('categoryModal');
            openModal('categoryFormModal');
        }

        function openEditCategoryModal(categoryId) {
            fetch(`/api/restaurants/{{ $restaurant->id }}/categories/${categoryId}`)
                .then(response => response.json())
                .then(category => {
                    document.getElementById('categoryFormTitle').textContent = 'Edit Category';
                    document.getElementById('categoryForm').action = `{{ route('admin.restaurant.categories.update', [$restaurant->id, ':id']) }}`.replace(':id', categoryId);
                    document.getElementById('categoryFormMethod').value = 'PUT';

                    document.getElementById('category_name').value = category.name || '';
                    document.getElementById('category_description').value = category.description || '';
                    document.getElementById('category_image_url').value = category.image || '';
                    document.getElementById('category_sort_order').value = category.sort_order || 0;
                    document.getElementById('category_is_active').checked = category.is_active ?? true;

                    closeModal('categoryModal');
                    openModal('categoryFormModal');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load category details');
                });
        }

        // Reload categories after form submission
        document.getElementById('categoryForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const method = document.getElementById('categoryFormMethod').value;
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
                closeModal('categoryFormModal');
                loadCategories();
                // Show success message
                if (data.message) {
                    alert(data.message);
                }
                location.reload(); // Reload to show updated categories list
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to save category: ' + (error.message || 'Unknown error'));
            });
        });

        function openEditModal(itemId) {
            fetch(`/api/restaurants/{{ $restaurant->id }}/food-items/${itemId}`)
                .then(response => response.json())
                .then(item => {
                    document.getElementById('modalTitle').textContent = 'Edit Food Item';
                    document.getElementById('foodItemForm').action = `{{ route('admin.restaurant.menu-items.update', [$restaurant->id, ':id']) }}`.replace(':id', itemId);
                    document.getElementById('formMethod').value = 'PUT';

                    document.getElementById('category_id').value = item.category_id || '';
                    document.getElementById('name').value = item.name || '';
                    document.getElementById('description').value = item.description || '';
                    document.getElementById('price').value = item.price || '';
                    document.getElementById('cost_price').value = item.cost_price || '';
                    document.getElementById('preparation_time').value = item.preparation_time || '';
                    document.getElementById('calories').value = item.calories || '';
                    document.getElementById('spice_level').value = item.spice_level || '';
                    document.getElementById('image_url').value = item.image || '';
                    document.getElementById('is_available').checked = item.is_available ?? true;
                    document.getElementById('is_featured').checked = item.is_featured ?? false;
                    document.getElementById('is_vegetarian').checked = item.is_vegetarian ?? false;
                    document.getElementById('is_vegan').checked = item.is_vegan ?? false;

                    openModal('foodItemModal');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load item details');
                });
        }
    </script>
    @endpush
@endsection
