@extends('layouts.app')

@section('content')
<!-- Animate.css & FontAwesome CDN for animations and icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<!-- SweetAlert2 for beautiful alerts -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css">

<style>
    body {
        background: #f8fafc;
    }
    .card {
        border: none;
        box-shadow: 0 6px 24px 0 rgba(62,57,107,.07), 0 1.5px 6px 0 rgba(62,57,107,.07);
        border-radius: 1.2rem;
        background: #fff;
        animation: fadeInUp 0.8s;
    }
    .btn-primary, .btn-warning, .btn-danger {
        transition: background 0.2s, box-shadow 0.2s, transform 0.15s;
    }
    .btn-primary:hover {
        background: #366ed4;
        transform: translateY(-3px) scale(1.04);
        box-shadow: 0 3px 16px 0 rgba(54,110,212,.16);
    }
    .btn-warning:hover {
        background: #ffc542;
        color: #222;
        transform: translateY(-3px) scale(1.06);
    }
    .btn-danger:hover {
        background: #f24a4a;
        transform: translateY(-2px) scale(1.06);
    }
    .table th, .table td {
        vertical-align: middle;
        border-top: none;
    }
    .table-striped>tbody>tr:nth-of-type(odd) {
        background-color: #f6fafd;
        transition: background-color .2s;
    }
    .edit-btn {
        box-shadow: 0 1px 5px 0 rgba(255,193,7,.13);
    }
    .edit-btn, .btn-danger {
        margin-right: 0.4rem;
    }
    .fade-in-anim {
        animation: fadeIn 1.25s;
    }
    /* Custom modal styling */
    .modal-content {
        border-radius: 1rem;
        box-shadow: 0 2px 16px 0 rgba(54,110,212,0.12);
        border: none;
    }
    .modal-header {
        border-bottom: none;
        background: #f6fafd;
        border-radius: 1rem 1rem 0 0;
    }
    .modal-footer {
        border-top: none;
        background: #f6fafd;
        border-radius: 0 0 1rem 1rem;
    }
    @media (max-width: 767px) {
        .card, .modal-content {
            border-radius: 0.8rem;
        }
    }
    /* Row hover animation */
    tbody tr {
        transition: box-shadow .22s, transform .22s;
    }
    tbody tr:hover {
        box-shadow: 0 3px 16px 0 rgba(54,110,212,.16);
        z-index: 1;
        background: #ebf0fa !important;
        transform: translateY(-2px) scale(1.011);
    }
</style>

<div class="container py-4 animate__animated animate__fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0 text-primary animate__animated animate__fadeInLeft">
            <i class="fa-solid fa-calendar-days me-2"></i>Academic Years
        </h3>
        <a class="btn btn-primary shadow-sm animate__animated animate__pulse animate__infinite" href="{{ route('AcademicYears.create') }}">
            <i class="fa-solid fa-plus me-1"></i> Add New Academic Year
        </a>
    </div>

    {{-- Academic Years List --}}
    <div class="card fade-in-anim mb-5">
        <div class="card-header d-flex align-items-center" style="background: #e8f0fe;">
            <h5 class="mb-0 fw-bold text-secondary"><i class="fa-regular fa-folder-open me-2"></i>List of Academic Years</h5>
        </div>
        <div class="card-body px-0">
            @if(session('success'))
                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        html: `<div style="font-size:1.1rem"><i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}</div>`,
                        showConfirmButton: false,
                        timer: 2600,
                        timerProgressBar: true,
                        background: "#f6fafd",
                        customClass: {
                            popup: 'animate__animated animate__fadeInDown'
                        }
                    });
                });
                </script>
            @endif

            <div class="table-responsive px-3">
                <table class="table align-middle table-striped table-hover shadow-sm animate__animated animate__fadeIn animate__faster">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col"><i class="fa-regular fa-calendar-days me-1"></i>Academic Year</th>
                            <th scope="col"><i class="fa-regular fa-calendar-plus me-1"></i>Start Date</th>
                            <th scope="col"><i class="fa-regular fa-calendar-minus me-1"></i>End Date</th>
                            <th scope="col"><i class="fa-solid fa-eye me-1"></i>Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($academicYears as $index => $year)
                            <tr class="fade-in-anim animate__animated animate__fadeInUp" style="animation-delay: {{ $index * 0.12 + 0.22 }}s;">
                                <td class="fw-semibold text-secondary">{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $year->year_tag }}</td>
                                <td>{{ \Carbon\Carbon::parse($year->start_date)->format('d-m-Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($year->end_date)->format('d-m-Y') }}</td>
                                <td>
                                    @if($year->status)
                                        <span class="badge bg-gradient bg-success text-light px-3 py-2 animate__animated animate__fadeInDown">
                                            <i class="fa-solid fa-circle-check me-1"></i>Active
                                        </span>
                                    @else
                                        <span class="badge bg-gradient bg-secondary text-light px-3 py-2 animate__animated animate__fadeInDown">
                                            <i class="fa-solid fa-circle-minus me-1"></i>Inactive
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <button 
                                        class="btn btn-warning btn-sm shadow-sm edit-btn animate__animated animate__pulse animate__infinite"
                                        type="button"
                                        data-id="{{ $year->academic_id }}"
                                        data-school_id="{{ $year->school_id }}"
                                        data-year_tag="{{ $year->year_tag }}"
                                        data-start_date="{{ \Carbon\Carbon::parse($year->start_date)->format('Y-m-d') }}"
                                        data-end_date="{{ \Carbon\Carbon::parse($year->end_date)->format('Y-m-d') }}"
                                        data-status="{{ $year->status ? 1 : 0 }}"
                                    >
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <form class="academic-year-delete-form" action="{{ route('AcademicYears.destroy', $year->academic_id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm btn-delete-year">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted animate__animated animate__fadeInDown">No academic years found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Academic Year Modal -->
<div class="modal fade animate__animated" id="editAcademicYearModal" tabindex="-1" aria-labelledby="editAcademicYearModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="editAcademicYearForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-primary fw-bold d-flex align-items-center" id="editAcademicYearModalLabel">
                    <i class="fa-solid fa-pen-to-square me-2"></i>Edit Academic Year
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-0">
                <div id="edit-form-errors" class="alert alert-danger d-none mb-3"></div>
                <div class="mb-3">
                    <label for="edit_school_id" class="form-label fw-semibold"><i class="fa-solid fa-school me-1"></i>School ID</label>
                    <input type="number" name="school_id" id="edit_school_id" class="form-control form-control-lg border-secondary" required>
                </div>
                <div class="mb-3">
                    <label for="edit_year_tag" class="form-label fw-semibold"><i class="fa-regular fa-calendar me-1"></i>Academic Year Name/Tag</label>
                    <input type="text" name="year_tag" id="edit_year_tag" class="form-control form-control-lg border-secondary" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label for="edit_start_date" class="form-label fw-semibold"><i class="fa-regular fa-calendar-plus me-1"></i>Start Date</label>
                    <input type="date" name="start_date" id="edit_start_date" class="form-control form-control-lg border-secondary" required>
                </div>
                <div class="mb-3">
                    <label for="edit_end_date" class="form-label fw-semibold"><i class="fa-regular fa-calendar-minus me-1"></i>End Date</label>
                    <input type="date" name="end_date" id="edit_end_date" class="form-control form-control-lg border-secondary" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold"><i class="fa-solid fa-toggle-on me-1"></i>Status</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="edit_status_active" value="1">
                            <label class="form-check-label fw-semibold text-success" for="edit_status_active">
                                <i class="fa-solid fa-circle-check me-1"></i>Active
                            </label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="edit_status_inactive" value="0">
                            <label class="form-check-label fw-semibold text-secondary" for="edit_status_inactive">
                                <i class="fa-solid fa-circle-minus me-1"></i>Inactive
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark me-1"></i>Cancel
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-arrow-up-right-dots me-1"></i>Update Academic Year
                </button>
            </div>
        </div>
    </form>
  </div>
</div>

<!-- Bootstrap 5 JS CDN (required for modal functionality) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>

<script>
$(function() {
    // Animate modal entrance
    let editModal = document.getElementById('editAcademicYearModal');
    editModal.addEventListener('show.bs.modal', function (e) {
        editModal.classList.remove('animate__fadeOutDown');
        editModal.classList.add('animate__fadeInUp');
    });
    editModal.addEventListener('hide.bs.modal', function (e) {
        editModal.classList.remove('animate__fadeInUp');
        editModal.classList.add('animate__fadeOutDown');
    });

    // Use jQuery to handle the edit button click and modal
    $('.edit-btn').on('click', function(e) {
        e.preventDefault();

        // Get data attributes
        var id = $(this).data('id');
        var school_id = $(this).data('school_id');
        var year_tag = $(this).data('year_tag');
        var start_date = $(this).data('start_date');
        var end_date = $(this).data('end_date');
        var status = $(this).data('status');

        // Set form action
        $('#editAcademicYearForm').attr('action', "{{ url('AcademicYears') }}/" + id);

        // Fill form fields
        $('#edit_school_id').val(school_id);
        $('#edit_year_tag').val(year_tag);
        $('#edit_start_date').val(start_date);
        $('#edit_end_date').val(end_date);

        if (status == 1 || status == "1") {
            $('#edit_status_active').prop('checked', true);
        } else {
            $('#edit_status_inactive').prop('checked', true);
        }
        $('#edit-form-errors').addClass('d-none').html('');

        // Show modal with fade-in animation
        var modal = new bootstrap.Modal(document.getElementById('editAcademicYearModal'));
        modal.show();
    });

    // Animate success/error with SweetAlert2 for form submission
    $('#editAcademicYearForm').on('submit', function(e) {
        e.preventDefault();

        var form = $(this);
        var actionUrl = form.attr('action');
        var formData = new FormData(this);

        // Animated button feedback
        var btn = form.find('button[type=submit]');
        btn.prop('disabled', true).addClass('animate__animated animate__pulse animate__repeat-2');

        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            success: function(response) {
                // Fade out modal, then show SweetAlert, then reload
                $('#editAcademicYearModal').modal('hide');
                setTimeout(function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Academic year updated!',
                        text: response.message ? response.message : 'The academic year was updated successfully.',
                        showConfirmButton: false,
                        timer: 1700,
                        background: "#f6fafd",
                        customClass: {
                            popup: 'animate__animated animate__fadeInDown'
                        }
                    }).then(() => {
                        location.reload();
                    });
                    // If user doesn't interact, reload after timer
                    setTimeout(function(){ location.reload(); }, 1700);
                }, 350);
            },
            error: function(xhr) {
                var errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                var errorHtml = '<ul class="mb-0">';
                $.each(errors, function(key, value) {
                    errorHtml += '<li>' + value[0] + '</li>';
                });
                errorHtml += '</ul>';
                $('#edit-form-errors').removeClass('d-none').html(errorHtml);

                if(typeof xhr.responseJSON === 'object' && xhr.responseJSON.message) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Update failed',
                        html: xhr.responseJSON.message || 'Please correct the form and try again.',
                        background: "#fff8f6",
                        confirmButtonColor: "#3085d6"
                    });
                }
                btn.prop('disabled', false).removeClass('animate__pulse animate__repeat-2');
            }
        });
    });

    // SweetAlert for Academic Year Delete confirmation
    $('.academic-year-delete-form').on('submit', function(e) {
        e.preventDefault();
        let form = this;

        Swal.fire({
            icon: 'warning',
            title: 'Delete Academic Year?',
            html: `<div style="font-size:1rem"><i class="fa-solid fa-circle-exclamation text-danger me-2"></i>
                   Are you sure you want to delete this academic year?</div>`,
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#f24a4a',
            cancelButtonColor: '#94a3b8',
            background: "#fff8f6",
            reverseButtons: true,
            focusCancel: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit the form after confirmation
                form.submit();
            }
        });
    });

});
</script>

@endsection
