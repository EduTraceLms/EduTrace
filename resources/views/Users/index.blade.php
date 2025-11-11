@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
            + Add New User
        </button>
    </div>

    {{-- Users List --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Users</h5>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Sl. No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>User Type</th>
                        <th>School</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->userType->type_name ?? '-' }}</td>
                            <td>{{ $user->school->school_name ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $user->email_verified_at ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No users found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('Users.store') }}" method="POST" id="createUserForm">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createUserModalLabel">Add User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="create-user-form-errors" class="alert alert-danger d-none"></div>
                <div class="mb-3">
                    <label for="user_name" class="form-label">Name</label>
                    <input type="text" name="name" id="user_name" class="form-control" maxlength="255" required>
                </div>
                <div class="mb-3">
                    <label for="user_email" class="form-label">Email</label>
                    <input type="email" name="email" id="user_email" class="form-control" maxlength="255" required>
                </div>
                <div class="mb-3">
                    <label for="user_password" class="form-label">Password</label>
                    <input type="password" name="password" id="user_password" class="form-control" maxlength="255" required>
                </div>
                <div class="mb-3">
                    <label for="user_type_id" class="form-label">User Type</label>
                    <select name="user_type_id" id="user_type_id" class="form-select" required>
                        <option value="">Select User Type</option>
                        @foreach($userTypes as $userType)
                            <option value="{{ $userType->user_type_id }}">{{ $userType->type_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="school_id" class="form-label">School</label>
                    <select name="school_id" id="school_id" class="form-select" required>
                        <option value="">Select School</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->school_id }}">{{ $school->school_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Add User</button>
            </div>
        </div>
    </form>
  </div>
</div>

<!-- Bootstrap 5 JS CDN (required for modal functionality) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Optionally, include jQuery if needed for AJAX -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(function() {
    // AJAX form submit for create user
    $('#createUserForm').on('submit', function(e) {
        e.preventDefault();

        var form = $(this);
        var actionUrl = form.attr('action');
        var formData = form.serialize();

        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            success: function(response) {
                location.reload();
            },
            error: function(xhr) {
                var errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                var errorHtml = '<ul class="mb-0">';
                $.each(errors, function(key, value) {
                    errorHtml += '<li>' + value[0] + '</li>';
                });
                errorHtml += '</ul>';
                $('#create-user-form-errors').removeClass('d-none').html(errorHtml);
            }
        });
    });

    // When modal is closed, reset form and errors
    $('#createUserModal').on('hidden.bs.modal', function () {
        $('#createUserForm')[0].reset();
        $('#create-user-form-errors').addClass('d-none').html('');
    });
});
</script>
@endsection
