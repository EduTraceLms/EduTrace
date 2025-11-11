@extends('layouts.app')

@section('content')
        <!-- Page Header -->
        
        <div class="d-flex justify-content-end mb-3">
            <a class="btn btn-sm btn-primary" href="{{ route('students.create') }}" target="_blank">
                + Add New Student
            </a>
        </div>

    {{-- Students List --}}
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Students List</h5>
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
                        <th>Admission No</th>
                        <th>Student Name</th>
                        <th>Gender</th>
                        <th>Class</th>
                        <th>Section</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $index => $student)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $student->admission_no }}</td>
                            <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                            <td>{{ $student->gender }}</td>
                            <td>{{ $student->class }}</td>
                            <td>{{ $student->section }}</td>
                            <td>{{ $student->phone_number }}</td>
                            <td>{{ $student->email }}</td>
                            <td>
                                <a href="{{ route('students.show', $student->student_id ?? $student->id) }}" class="btn btn-sm btn-info" title="View" target="_blank">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No students found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    </div>
    <!-- Toast Container -->
    <div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3"></div>

@endsection
