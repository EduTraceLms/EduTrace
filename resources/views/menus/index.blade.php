@extends('layouts.app')

@section('content')

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    document.addEventListener("DOMContentLoaded", function () {
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000
        });
    });
</script>
@endif

@if($errors->any())
<script>
    document.addEventListener("DOMContentLoaded", function () {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            html: `{!! implode('<br>', $errors->all()) !!}`
        });
    });
</script>
@endif

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Sidebar Menus</h5>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addMenuModal">
            + Add Menu
        </button>
    </div>
    <div class="card-body">
        @if($menus->count() > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Menu Name</th>
                        <th>URL</th>
                        <th>Icon</th>
                        <th>Parent</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($menus as $menu)
                        <tr>
                            <td>{{ $menu->menu_id }}</td>
                            <td>{{ $menu->menu_name }}</td>
                            <td>{{ $menu->menu_url }}</td>
                            <td><i class="{{ $menu->menu_icon }}"></i> {{ $menu->menu_icon }}</td>
                            <td>{{ $menu->parent_id ? $menu->parent_id : '-' }}</td>
                            <td>{{ $menu->order_no }}</td>
                            <td>
                                @if($menu->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <!-- Edit Button -->
                                <button 
                                    type="button" 
                                    class="btn btn-sm btn-warning edit-btn" 
                                    data-id="{{ $menu->menu_id }}"
                                    data-name="{{ $menu->menu_name }}"
                                    data-url="{{ $menu->menu_url }}"
                                    data-icon="{{ $menu->menu_icon }}"
                                    data-parent="{{ $menu->parent_id }}"
                                    data-order="{{ $menu->order_no }}"
                                    data-status="{{ $menu->is_active }}"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editMenuModal">
                                    Edit
                                </button>

                                <!-- Delete Button -->
                                <form action="{{ route('menus.destroy', $menu->menu_id) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger delete-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No menus found.</p>
        @endif
    </div>
</div>

<!-- Add Menu Modal -->
<div class="modal fade" id="addMenuModal" tabindex="-1" aria-labelledby="addMenuModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('menus.store') }}" method="POST">
        @csrf
        <div class="modal-body">
            <div class="mb-2">
                <label class="form-label">Menu Name</label>
                <input type="text" class="form-control" name="menu_name" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Menu URL</label>
                <input type="text" class="form-control" name="menu_url" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Menu Icon</label>
                <input type="text" class="form-control" name="menu_icon" placeholder="fa fa-home or bi bi-people">
            </div>
            <div class="mb-2">
                <label class="form-label">Parent Menu</label>
                <select class="form-select" name="parent_id">
                    <option value="">-- None --</option>
                    @foreach($menus as $m)
                        <option value="{{ $m->menu_id }}">{{ $m->menu_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-2">
                <label class="form-label">Order No</label>
                <input type="number" class="form-control" name="order_no" value="0">
            </div>
            <div class="mb-2">
                <label class="form-label">Status</label>
                <div>
                    <input type="radio" name="is_active" value="1" checked> Active
                    <input type="radio" name="is_active" value="0"> Inactive
                </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Menu Modal (Single, reusable) -->
<div class="modal fade" id="editMenuModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="editMenuForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
            <div class="mb-2">
                <label class="form-label">Menu Name</label>
                <input type="text" class="form-control" id="edit_menu_name" name="menu_name" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Menu URL</label>
                <input type="text" class="form-control" id="edit_menu_url" name="menu_url" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Menu Icon</label>
                <input type="text" class="form-control" id="edit_menu_icon" name="menu_icon">
            </div>
            <div class="mb-2">
                <label class="form-label">Parent Menu</label>
                <select class="form-select" id="edit_parent_id" name="parent_id">
                    <option value="">-- None --</option>
                    @foreach($menus as $m)
                        <option value="{{ $m->menu_id }}">{{ $m->menu_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-2">
                <label class="form-label">Order No</label>
                <input type="number" class="form-control" id="edit_order_no" name="order_no">
            </div>
            <div class="mb-2">
                <label class="form-label">Status</label>
                <div>
                    <input type="radio" id="edit_active" name="is_active" value="1"> Active
                    <input type="radio" id="edit_inactive" name="is_active" value="0"> Inactive
                </div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- JS --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    // SweetAlert Delete
    document.querySelectorAll(".delete-btn").forEach(btn => {
        btn.addEventListener("click", function () {
            let form = this.closest("form");
            Swal.fire({
                title: "Are you sure?",
                text: "This menu will be deleted permanently!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
                reverseButtons: true
            }).then(result => {
                if (result.isConfirmed) form.submit();
            });
        });
    });

    // Edit modal populate
    document.querySelectorAll(".edit-btn").forEach(btn => {
        btn.addEventListener("click", function () {
            const id = this.dataset.id;
            document.getElementById("editMenuForm").action = `/menus/${id}`;

            document.getElementById("edit_menu_name").value = this.dataset.name;
            document.getElementById("edit_menu_url").value = this.dataset.url;
            document.getElementById("edit_menu_icon").value = this.dataset.icon;
            document.getElementById("edit_order_no").value = this.dataset.order;

            // Parent dropdown
            document.getElementById("edit_parent_id").value = this.dataset.parent || "";

            // Status radio
            if (this.dataset.status == "1") {
                document.getElementById("edit_active").checked = true;
            } else {
                document.getElementById("edit_inactive").checked = true;
            }
        });
    });
});
</script>

@endsection
