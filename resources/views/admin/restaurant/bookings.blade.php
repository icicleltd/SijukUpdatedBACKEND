@extends('tyro-dashboard::layouts.admin')

@section('title', 'Bookings - ' . $restaurant->name)

@section('breadcrumb')
    <a href="{{ route('tyro-dashboard.index') }}">Dashboard</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('restaurant.index') }}">Restaurants</a>
    <span class="breadcrumb-separator">/</span>
    <a href="{{ route('admin.restaurant.details', $restaurant->id) }}">{{ $restaurant->name }}</a>
    <span class="breadcrumb-separator">/</span>
    <span>Bookings</span>
@endsection

@section('content')
    @include('admin.restaurant._restaurant-selector')

    <div class="page-header">
        <div class="page-header-row">
            <div>
                <h1 class="page-title">Bookings</h1>
                <p class="page-description">Manage reservations</p>
            </div>
            <button class="btn btn-primary" onclick="openCreateModal()">New Booking</button>
        </div>
    </div>

    <div class="card">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Customer</th>
                        <th>Table</th>
                        <th>Party Size</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>
                                <div style="font-weight: 500;">{{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}</div>
                                <div class="text-secondary" style="font-size: 0.875rem;">{{ \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') }}</div>
                            </td>
                            <td>
                                <div>{{ $booking->customer_name }}</div>
                                <div class="text-secondary" style="font-size: 0.875rem;">{{ $booking->customer_phone }}</div>
                            </td>
                            <td>{{ $booking->table ? $booking->table->table_number : 'Unassigned' }}</td>
                            <td>{{ $booking->guest_count ?? '-' }}</td>
                            <td>
                                @php
                                    $statusClasses = [
                                        'pending' => 'warning',
                                        'confirmed' => 'info',
                                        'seated' => 'success',
                                        'completed' => 'secondary',
                                        'cancelled' => 'danger',
                                        'no_show' => 'danger'
                                    ];
                                    $badgeClass = $statusClasses[$booking->status] ?? 'secondary';
                                @endphp
                                <span class="badge badge-{{ $badgeClass }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button class="btn btn-sm btn-ghost" onclick="openEditModal({{ $booking->id }})">Edit</button>
                                    <form action="{{ route('admin.restaurant.bookings.destroy', [$restaurant->id, $booking->id]) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this booking?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-ghost text-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">No bookings found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bookings->hasPages())
            <div class="card-footer">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>

    <!-- Create/Edit Modal -->
    <div class="modal-overlay" id="bookingModal">
        <div class="modal" style="max-width: 700px;">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">New Booking</h3>
                <button type="button" class="modal-close" onclick="closeModal('bookingModal')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="bookingForm" method="POST">
                @csrf
                <input type="hidden" id="formMethod" name="_method" value="POST">
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="form-group">
                        <label for="table_id" class="form-label">Table <span class="text-danger">*</span></label>
                        <div style="display: flex; gap: 0.5rem;">
                            <select name="table_id" id="table_id" class="form-input" required style="flex: 1;">
                                <option value="">Select Table</option>
                                @php
                                    $tablesDropdown = $restaurant->tables()->orderBy('table_number')->get();
                                @endphp
                                @foreach($tablesDropdown as $table)
                                    <option value="{{ $table->id }}" data-capacity="{{ $table->capacity }}">
                                        Table {{ $table->table_number }} (Capacity: {{ $table->capacity }})
                                        @if($table->status !== 'available')
                                            - {{ ucfirst($table->status) }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-secondary" onclick="openTableModal()" style="white-space: nowrap;">Manage</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="customer_name" class="form-label">Customer Name <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" id="customer_name" class="form-input" required maxlength="255">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="customer_phone" class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="text" name="customer_phone" id="customer_phone" class="form-input" required maxlength="20">
                        </div>

                        <div class="form-group">
                            <label for="customer_email" class="form-label">Email</label>
                            <input type="email" name="customer_email" id="customer_email" class="form-input" maxlength="255">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="booking_date" class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" name="booking_date" id="booking_date" class="form-input" required min="{{ date('Y-m-d') }}">
                        </div>

                        <div class="form-group">
                            <label for="booking_time" class="form-label">Time <span class="text-danger">*</span></label>
                            <input type="time" name="booking_time" id="booking_time" class="form-input" required>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="party_size" class="form-label">Party Size <span class="text-danger">*</span></label>
                            <input type="number" name="party_size" id="party_size" class="form-input" min="1" required>
                        </div>

                        <div class="form-group">
                            <label for="duration" class="form-label">Duration (minutes)</label>
                            <input type="number" name="duration" id="duration" class="form-input" min="30" max="480" value="120">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-input">
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="seated">Seated</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="no_show">No Show</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="special_requests" class="form-label">Special Requests</label>
                        <textarea name="special_requests" id="special_requests" class="form-textarea" rows="3" maxlength="1000"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('bookingModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Management Modal -->
    <div class="modal-overlay" id="tableModal">
        <div class="modal" style="max-width: 600px;">
            <div class="modal-header">
                <h3 class="modal-title" id="tableModalTitle">Manage Tables</h3>
                <button type="button" class="modal-close" onclick="closeModal('tableModal')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <div style="margin-bottom: 1.5rem;">
                    <button type="button" class="btn btn-primary" onclick="openCreateTableModal()" style="width: 100%;">+ Add New Table</button>
                </div>
                <div id="tablesList">
                    @php
                        $tablesList = $restaurant->tables()->orderBy('table_number')->get();
                    @endphp
                    @foreach($tablesList as $table)
                        <div class="card" style="margin-bottom: 0.75rem; padding: 1rem;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <div style="font-weight: 500;">Table {{ $table->table_number }}</div>
                                    <div style="font-size: 0.875rem; color: var(--muted-foreground); margin-top: 0.25rem;">
                                        Capacity: {{ $table->capacity }} seats
                                        @if($table->area)
                                            • Area: {{ $table->area }}
                                        @endif
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--muted-foreground); margin-top: 0.25rem;">
                                        @php
                                            $statusClasses = [
                                                'available' => 'success',
                                                'occupied' => 'danger',
                                                'reserved' => 'warning',
                                                'maintenance' => 'secondary'
                                            ];
                                            $badgeClass = $statusClasses[$table->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $badgeClass }}">
                                            {{ ucfirst($table->status) }}
                                        </span>
                                        <span style="margin-left: 0.5rem;">
                                            {{ $table->bookings_count ?? 0 }} bookings
                                        </span>
                                    </div>
                                </div>
                                <div style="display: flex; gap: 0.5rem;">
                                    <button type="button" class="btn btn-sm btn-ghost" onclick="openEditTableModal({{ $table->id }})">Edit</button>
                                    @if($table->status === 'available' && ($table->bookings_count ?? 0) === 0 && ($table->orders_count ?? 0) === 0)
                                        <form action="{{ route('admin.restaurant.tables.destroy', [$restaurant->id, $table->id]) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this table?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-ghost text-danger">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                    @if($tablesList->count() === 0)
                        <p class="text-center text-secondary" style="padding: 2rem;">No tables found. Create one to get started.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Create/Edit Table Modal -->
    <div class="modal-overlay" id="tableFormModal">
        <div class="modal" style="max-width: 500px;">
            <div class="modal-header">
                <h3 class="modal-title" id="tableFormTitle">Add Table</h3>
                <button type="button" class="modal-close" onclick="closeModal('tableFormModal')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form id="tableForm" method="POST">
                @csrf
                <input type="hidden" id="tableFormMethod" name="_method" value="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="table_number" class="form-label">Table Number <span class="text-danger">*</span></label>
                        <input type="text" name="table_number" id="table_number" class="form-input" required maxlength="50">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label for="table_capacity" class="form-label">Capacity <span class="text-danger">*</span></label>
                            <input type="number" name="capacity" id="table_capacity" class="form-input" min="1" required>
                        </div>

                        <div class="form-group">
                            <label for="table_area" class="form-label">Area</label>
                            <input type="text" name="area" id="table_area" class="form-input" maxlength="255" placeholder="e.g., Main Hall, Patio">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="table_status" class="form-label">Status</label>
                        <select name="status" id="table_status" class="form-input">
                            <option value="available">Available</option>
                            <option value="occupied">Occupied</option>
                            <option value="reserved">Reserved</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('tableFormModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('booking_date').value = '{{ date('Y-m-d') }}';
        document.getElementById('booking_time').value = '{{ date('H:i') }}';

        function openCreateModal() {
            document.getElementById('modalTitle').textContent = 'New Booking';
            document.getElementById('bookingForm').action = '{{ route("admin.restaurant.bookings.store", $restaurant->id) }}';
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('bookingForm').reset();
            document.getElementById('booking_date').value = '{{ date('Y-m-d') }}';
            document.getElementById('booking_time').value = '{{ date('H:i') }}';
            document.getElementById('duration').value = '120';
            document.getElementById('status').value = 'pending';
            openModal('bookingModal');
        }

        function openEditModal(bookingId) {
            fetch(`/api/restaurants/{{ $restaurant->id }}/bookings/${bookingId}`)
                .then(response => response.json())
                .then(booking => {
                    document.getElementById('modalTitle').textContent = 'Edit Booking';
                    document.getElementById('bookingForm').action = `{{ route('admin.restaurant.bookings.update', [$restaurant->id, ':id']) }}`.replace(':id', bookingId);
                    document.getElementById('formMethod').value = 'PUT';

                    document.getElementById('table_id').value = booking.table_id || '';
                    document.getElementById('customer_name').value = booking.customer_name || '';
                    document.getElementById('customer_phone').value = booking.customer_phone || '';
                    document.getElementById('customer_email').value = booking.customer_email || '';
                    document.getElementById('booking_date').value = booking.booking_date || '';
                    document.getElementById('booking_time').value = booking.booking_time ? booking.booking_time.substring(0, 5) : '';
                    document.getElementById('party_size').value = booking.guest_count || booking.party_size || '';
                    document.getElementById('duration').value = booking.duration || '120';
                    document.getElementById('status').value = booking.status || 'pending';
                    document.getElementById('special_requests').value = booking.special_requests || '';

                    openModal('bookingModal');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load booking details');
                });
        }

        // Update party size max based on selected table capacity
        document.getElementById('table_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const capacity = selectedOption ? parseInt(selectedOption.dataset.capacity) : null;
            if (capacity) {
                document.getElementById('party_size').max = capacity;
            }
        });

        function loadTables() {
            fetch(`/api/restaurants/{{ $restaurant->id }}/tables`)
                .then(response => response.json())
                .then(data => {
                    const select = document.getElementById('table_id');
                    const currentValue = select.value;
                    select.innerHTML = '<option value="">Select Table</option>';
                    (data.data || data).forEach(table => {
                        const option = document.createElement('option');
                        option.value = table.id;
                        option.dataset.capacity = table.capacity;
                        option.textContent = `Table ${table.table_number} (Capacity: ${table.capacity})${table.status !== 'available' ? ' - ' + table.status.charAt(0).toUpperCase() + table.status.slice(1) : ''}`;
                        select.appendChild(option);
                    });
                    if (currentValue) {
                        select.value = currentValue;
                    }
                });
        }

        function openTableModal() {
            openModal('tableModal');
        }

        function openCreateTableModal() {
            document.getElementById('tableFormTitle').textContent = 'Add Table';
            document.getElementById('tableForm').action = '{{ route("admin.restaurant.tables.store", $restaurant->id) }}';
            document.getElementById('tableFormMethod').value = 'POST';
            document.getElementById('tableForm').reset();
            document.getElementById('table_status').value = 'available';
            closeModal('tableModal');
            openModal('tableFormModal');
        }

        function openEditTableModal(tableId) {
            fetch(`/api/restaurants/{{ $restaurant->id }}/tables/${tableId}`)
                .then(response => response.json())
                .then(table => {
                    document.getElementById('tableFormTitle').textContent = 'Edit Table';
                    document.getElementById('tableForm').action = `{{ route('admin.restaurant.tables.update', [$restaurant->id, ':id']) }}`.replace(':id', tableId);
                    document.getElementById('tableFormMethod').value = 'PUT';

                    document.getElementById('table_number').value = table.table_number || '';
                    document.getElementById('table_capacity').value = table.capacity || '';
                    document.getElementById('table_area').value = table.area || '';
                    document.getElementById('table_status').value = table.status || 'available';

                    closeModal('tableModal');
                    openModal('tableFormModal');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load table details');
                });
        }

        // Handle table form submission
        document.getElementById('tableForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const method = document.getElementById('tableFormMethod').value;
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
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    return response.text().then(text => {
                        console.error('Non-JSON response:', text.substring(0, 500));
                        throw new Error('Server returned non-JSON response. Please check the form fields and try again.');
                    });
                }

                return response.json().then(data => {
                    if (!response.ok) {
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
                closeModal('tableFormModal');
                loadTables();
                if (data.message) {
                    alert(data.message);
                }
                location.reload();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to save table: ' + (error.message || 'Unknown error'));
            });
        });
    </script>
    @endpush
@endsection
