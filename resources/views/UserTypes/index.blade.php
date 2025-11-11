@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createUserTypeModal">
            + Add New User Type
        </button>
    </div>

    {{-- User Types List --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">User Types</h5>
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
                        <th>User Type Name</th>
                        <th>Description</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($userTypes as $index => $userType)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $userType->type_name }}</td>
                            <td>{{ $userType->description }}</td>
                            <td>
                                <span class="badge {{ $userType->status ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $userType->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No user types found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create User Type Modal -->
<div class="modal fade" id="createUserTypeModal" tabindex="-1" aria-labelledby="createUserTypeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('UserTypes.store') }}" method="POST" id="createUserTypeForm">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createUserTypeModalLabel">Add User Type</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="create-form-errors" class="alert alert-danger d-none"></div>
                <div class="mb-3">
                    <label for="user_type_name" class="form-label">User Type Name</label>
                    <input type="text" name="type_name" id="user_type_name" class="form-control" maxlength="50" required>
                </div>
                <div class="mb-3">
                    <label for="user_type_description" class="form-label">Description</label>
                    <textarea name="description" id="user_type_description" class="form-control" maxlength="255"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="status_active" value="1" checked>
                            <label class="form-check-label" for="status_active">Active</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="status_inactive" value="0">
                            <label class="form-check-label" for="status_inactive">Inactive</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Add User Type</button>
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
    // AJAX form submit for create
    $('#createUserTypeForm').on('submit', function(e) {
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
                $('#create-form-errors').removeClass('d-none').html(errorHtml);
            }
        });
    });

    // When modal is closed, reset form and errors
    $('#createUserTypeModal').on('hidden.bs.modal', function () {
        $('#createUserTypeForm')[0].reset();
        $('#create-form-errors').addClass('d-none').html('');
    });

    // Toggle status AJAX
    $('.toggle-status-btn').on('change', function() {
        var userTypeId = $(this).data('id');
        var isChecked = $(this).is(':checked');
        var $badge = $(this).closest('td').find('.badge');
        var $label = $(this).closest('td').find('.form-check-label span');

        $.ajax({
            url: '/UserTypes/' + userTypeId,
            type: 'PUT',
            data: {
                _token: '{{ csrf_token() }}',
                status: isChecked ? 1 : 0,
                // The following fields are required for validation, so we fetch them from the row
                type_name: $(this).closest('tr').find('td').eq(1).text().trim(),
                description: $(this).closest('tr').find('td').eq(2).text().trim()
            },
            success: function(response) {
                // Update badge color and text
                if(isChecked) {
                    $badge.removeClass('bg-secondary').addClass('bg-success').text('Active');
                } else {
                    $badge.removeClass('bg-success').addClass('bg-secondary').text('Inactive');
                }
            },
            error: function(xhr) {
                // Optionally, show error and revert toggle
                alert('Failed to update status.');
                $(this).prop('checked', !isChecked);
            }.bind(this)
        });
    });
});
</script>
@endsection
