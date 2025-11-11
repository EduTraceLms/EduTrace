@extends('layouts.app')

@section('title', 'Report Cards')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-file-alt me-2"></i>Report Cards
            </h1>
            <p class="text-muted">Manage student report cards and academic performance</p>
        </div>
        <div>
            <a href="{{ route('report-cards.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create Report Card
            </a>
            <a href="{{ route('report-cards.generate') }}" class="btn btn-outline-primary">
                <i class="fas fa-magic me-2"></i>Generate Report
            </a>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h6 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filters
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('report-cards.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="academic_year_id" class="form-label">Academic Year</label>
                    <select name="academic_year_id" id="academic_year_id" class="form-select">
                        <option value="">All Years</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}" {{ request('academic_year_id') == $year->id ? 'selected' : '' }}>
                                {{ $year->year }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="school_standard_id" class="form-label">Standard</label>
                    <select name="school_standard_id" id="school_standard_id" class="form-select">
                        <option value="">All Standards</option>
                        @foreach($standards as $standard)
                            <option value="{{ $standard->id }}" {{ request('school_standard_id') == $standard->id ? 'selected' : '' }}>
                                {{ $standard->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="school_section_id" class="form-label">Section</label>
                    <select name="school_section_id" id="school_section_id" class="form-select">
                        <option value="">All Sections</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" {{ request('school_section_id') == $section->id ? 'selected' : '' }}>
                                {{ $section->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="term" class="form-label">Term</label>
                    <select name="term" id="term" class="form-select">
                        <option value="">All Terms</option>
                        @foreach($terms as $term)
                            <option value="{{ $term }}" {{ request('term') == $term ? 'selected' : '' }}>
                                {{ $term }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           placeholder="Search by student name or ID..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Filter
                    </button>
                    <a href="{{ route('report-cards.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Report Cards Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0">
                <i class="fas fa-list me-2"></i>Report Cards ({{ $reportCards->total() }})
            </h6>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="printSelected()">
                    <i class="fas fa-print me-1"></i>Print Selected
                </button>
                <button type="button" class="btn btn-sm btn-outline-success" onclick="exportSelected()">
                    <i class="fas fa-download me-1"></i>Export
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            @if($reportCards->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="30">
                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                </th>
                                <th>Student</th>
                                <th>Academic Year</th>
                                <th>Class</th>
                                <th>Term</th>
                                <th>Marks</th>
                                <th>Percentage</th>
                                <th>Grade</th>
                                <th>Rank</th>
                                <th>Status</th>
                                <th>Generated</th>
                                <th width="120">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reportCards as $reportCard)
                                <tr>
                                    <td>
                                        <input type="checkbox" name="selected_cards[]" value="{{ $reportCard->id }}" 
                                               class="form-check-input card-checkbox">
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                                                {{ substr($reportCard->student->first_name, 0, 1) }}{{ substr($reportCard->student->last_name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $reportCard->student->first_name }} {{ $reportCard->student->last_name }}</div>
                                                <small class="text-muted">{{ $reportCard->student->student_id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $reportCard->academicYear->year }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ $reportCard->schoolStandard->name }}</div>
                                            <small class="text-muted">{{ $reportCard->schoolSection->name }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $reportCard->term }}</span>
                                    </td>
                                    <td>
                                        <div class="text-center">
                                            <div class="fw-semibold">{{ number_format($reportCard->obtained_marks, 1) }}/{{ number_format($reportCard->total_marks, 1) }}</div>
                                            <small class="text-muted">{{ $reportCard->attendance_percentage }}% Attendance</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress me-2" style="width: 60px; height: 8px;">
                                                <div class="progress-bar 
                                                    @if($reportCard->percentage >= 80) bg-success
                                                    @elseif($reportCard->percentage >= 60) bg-warning
                                                    @else bg-danger @endif" 
                                                     style="width: {{ $reportCard->percentage }}%"></div>
                                            </div>
                                            <span class="fw-semibold">{{ number_format($reportCard->percentage, 1) }}%</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge 
                                            @if($reportCard->grade == 'A+') bg-success
                                            @elseif(in_array($reportCard->grade, ['A', 'B+'])) bg-primary
                                            @elseif(in_array($reportCard->grade, ['B', 'C+'])) bg-warning
                                            @else bg-danger @endif">
                                            {{ $reportCard->grade }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($reportCard->rank)
                                            <span class="badge bg-dark">#{{ $reportCard->rank }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        {!! $reportCard->status_badge !!}
                                    </td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ $reportCard->generatedBy->name ?? 'System' }}</div>
                                            <small class="text-muted">{{ $reportCard->created_at->format('M d, Y') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('report-cards.show', $reportCard) }}" 
                                               class="btn btn-sm btn-outline-primary" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('report-cards.edit', $reportCard) }}" 
                                               class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('report-cards.print', $reportCard) }}" 
                                               class="btn btn-sm btn-outline-info" title="Print" target="_blank">
                                                <i class="fas fa-print"></i>
                                            </a>
                                            <form action="{{ route('report-cards.toggle-status', $reportCard) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-{{ $reportCard->status === 'active' ? 'secondary' : 'success' }}" 
                                                        title="{{ $reportCard->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                                    <i class="fas fa-{{ $reportCard->status === 'active' ? 'pause' : 'play' }}"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="card-footer bg-white">
                    {{ $reportCards->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-file-alt fa-4x text-muted"></i>
                    </div>
                    <h5 class="text-muted">No Report Cards Found</h5>
                    <p class="text-muted">Start by creating your first report card.</p>
                    <a href="{{ route('report-cards.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create Report Card
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 14px;
    font-weight: 600;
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
}

.table td {
    vertical-align: middle;
    border-color: #f1f3f4;
}

.card {
    border: none;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}

.btn-group .btn {
    border-radius: 0.375rem;
    margin-right: 2px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Select All functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const cardCheckboxes = document.querySelectorAll('.card-checkbox');
    
    selectAllCheckbox.addEventListener('change', function() {
        cardCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
    
    cardCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const checkedBoxes = document.querySelectorAll('.card-checkbox:checked');
            selectAllCheckbox.checked = checkedBoxes.length === cardCheckboxes.length;
            selectAllCheckbox.indeterminate = checkedBoxes.length > 0 && checkedBoxes.length < cardCheckboxes.length;
        });
    });
});

function printSelected() {
    const selectedCards = document.querySelectorAll('.card-checkbox:checked');
    if (selectedCards.length === 0) {
        alert('Please select at least one report card to print.');
        return;
    }
    
    const cardIds = Array.from(selectedCards).map(cb => cb.value);
    // Implement print functionality
    console.log('Printing cards:', cardIds);
}

function exportSelected() {
    const selectedCards = document.querySelectorAll('.card-checkbox:checked');
    if (selectedCards.length === 0) {
        alert('Please select at least one report card to export.');
        return;
    }
    
    const cardIds = Array.from(selectedCards).map(cb => cb.value);
    // Implement export functionality
    console.log('Exporting cards:', cardIds);
}
</script>
@endsection
