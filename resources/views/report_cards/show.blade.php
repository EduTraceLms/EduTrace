@extends('layouts.app')

@section('title', 'Report Card - ' . $reportCard->student->first_name . ' ' . $reportCard->student->last_name)

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-file-alt me-2"></i>Report Card
            </h1>
            <p class="text-muted">{{ $reportCard->student->first_name }} {{ $reportCard->student->last_name }} - {{ $reportCard->term }}</p>
        </div>
        <div>
            <a href="{{ route('report-cards.index') }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-2"></i>Back to Report Cards
            </a>
            <a href="{{ route('report-cards.print', $reportCard) }}" class="btn btn-primary" target="_blank">
                <i class="fas fa-print me-2"></i>Print Report Card
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Student Information -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-user me-2"></i>Student Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="avatar-lg bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                            {{ substr($reportCard->student->first_name, 0, 1) }}{{ substr($reportCard->student->last_name, 0, 1) }}
                        </div>
                        <h5 class="mb-1">{{ $reportCard->student->first_name }} {{ $reportCard->student->last_name }}</h5>
                        <p class="text-muted mb-0">Student ID: {{ $reportCard->student->student_id }}</p>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h5 text-primary mb-0">{{ $reportCard->academicYear->year }}</div>
                                <small class="text-muted">Academic Year</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h5 text-success mb-0">{{ $reportCard->schoolStandard->name }}</div>
                                <small class="text-muted">Standard</small>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-2">
                        <strong>Section:</strong> {{ $reportCard->schoolSection->name }}
                    </div>
                    <div class="mb-2">
                        <strong>Term:</strong> 
                        <span class="badge bg-secondary">{{ $reportCard->term }}</span>
                    </div>
                    <div class="mb-2">
                        <strong>Status:</strong> 
                        {!! $reportCard->status_badge !!}
                    </div>
                    <div class="mb-0">
                        <strong>Generated:</strong> {{ $reportCard->created_at->format('M d, Y H:i') }}
                    </div>
                </div>
            </div>

            <!-- Performance Summary -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>Performance Summary
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="h3 text-primary mb-0">{{ number_format($reportCard->percentage, 1) }}%</div>
                            <small class="text-muted">Overall Percentage</small>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="h3 text-{{ $reportCard->percentage >= 80 ? 'success' : ($reportCard->percentage >= 60 ? 'warning' : 'danger') }} mb-0">
                                {{ $reportCard->grade }}
                            </div>
                            <small class="text-muted">Grade</small>
                        </div>
                    </div>
                    
                    <div class="progress mb-3" style="height: 10px;">
                        <div class="progress-bar 
                            @if($reportCard->percentage >= 80) bg-success
                            @elseif($reportCard->percentage >= 60) bg-warning
                            @else bg-danger @endif" 
                             style="width: {{ $reportCard->percentage }}%"></div>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h5 text-info mb-0">{{ number_format($reportCard->obtained_marks, 1) }}</div>
                                <small class="text-muted">Obtained</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h5 text-secondary mb-0">{{ number_format($reportCard->total_marks, 1) }}</div>
                                <small class="text-muted">Total</small>
                            </div>
                        </div>
                    </div>
                    
                    @if($reportCard->rank)
                        <hr>
                        <div class="text-center">
                            <div class="h4 text-dark mb-0">#{{ $reportCard->rank }}</div>
                            <small class="text-muted">Class Rank</small>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Attendance -->
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-calendar-check me-2"></i>Attendance
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="h2 text-{{ $reportCard->attendance_percentage >= 75 ? 'success' : 'warning' }} mb-0">
                            {{ number_format($reportCard->attendance_percentage, 1) }}%
                        </div>
                        <small class="text-muted">Attendance Percentage</small>
                    </div>
                    
                    <div class="progress mt-3" style="height: 8px;">
                        <div class="progress-bar bg-{{ $reportCard->attendance_percentage >= 75 ? 'success' : 'warning' }}" 
                             style="width: {{ $reportCard->attendance_percentage }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subject Details -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning text-dark">
                    <h6 class="mb-0">
                        <i class="fas fa-book me-2"></i>Subject-wise Performance
                    </h6>
                </div>
                <div class="card-body p-0">
                    @if($reportCard->reportCardSubjects->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Subject</th>
                                        <th>Code</th>
                                        <th>Total</th>
                                        <th>Obtained</th>
                                        <th>Percentage</th>
                                        <th>Grade</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reportCard->reportCardSubjects as $subject)
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">{{ $subject->subject_name }}</div>
                                            </td>
                                            <td>
                                                @if($subject->subject_code)
                                                    <span class="badge bg-light text-dark">{{ $subject->subject_code }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="fw-semibold">{{ number_format($subject->total_marks, 1) }}</span>
                                            </td>
                                            <td>
                                                <span class="fw-semibold text-{{ $subject->percentage >= 80 ? 'success' : ($subject->percentage >= 60 ? 'warning' : 'danger') }}">
                                                    {{ number_format($subject->obtained_marks, 1) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="progress me-2" style="width: 60px; height: 6px;">
                                                        <div class="progress-bar bg-{{ $subject->status_color }}" 
                                                             style="width: {{ $subject->percentage }}%"></div>
                                                    </div>
                                                    <span class="fw-semibold">{{ number_format($subject->percentage, 1) }}%</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $subject->status_color }}">
                                                    {{ $subject->grade }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($subject->remarks)
                                                    <small class="text-muted">{{ Str::limit($subject->remarks, 30) }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-book fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">No subjects found</h6>
                            <p class="text-muted">This report card doesn't have any subject details.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Remarks -->
            @if($reportCard->remarks)
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-comment me-2"></i>General Remarks
                        </h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $reportCard->remarks }}</p>
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <a href="{{ route('report-cards.edit', $reportCard) }}" class="btn btn-warning w-100 mb-2">
                                <i class="fas fa-edit me-2"></i>Edit Report Card
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('report-cards.print', $reportCard) }}" class="btn btn-info w-100 mb-2" target="_blank">
                                <i class="fas fa-print me-2"></i>Print Report Card
                            </a>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{ route('report-cards.toggle-status', $reportCard) }}" method="POST" class="d-inline w-100">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-{{ $reportCard->status === 'active' ? 'secondary' : 'success' }} w-100 mb-2">
                                    <i class="fas fa-{{ $reportCard->status === 'active' ? 'pause' : 'play' }} me-2"></i>
                                    {{ $reportCard->status === 'active' ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <form action="{{ route('report-cards.destroy', $reportCard) }}" method="POST" 
                                  class="d-inline w-100" 
                                  onsubmit="return confirm('Are you sure you want to delete this report card? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100 mb-2">
                                    <i class="fas fa-trash me-2"></i>Delete Report Card
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-lg {
    width: 80px;
    height: 80px;
    font-size: 32px;
    font-weight: 700;
}

.progress {
    border-radius: 4px;
    overflow: hidden;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #6c757d;
    font-size: 0.875rem;
    background-color: #f8f9fc;
}

.table td {
    vertical-align: middle;
    border-color: #f1f3f4;
}

.card {
    border: none;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}

.btn {
    border-radius: 0.375rem;
}

.badge {
    font-size: 0.75rem;
    font-weight: 600;
}
</style>
@endsection
