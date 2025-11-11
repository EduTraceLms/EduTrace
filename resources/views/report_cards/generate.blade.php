@extends('layouts.app')

@section('title', 'Generate Report Card')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-magic me-2"></i>Generate Report Card
            </h1>
            <p class="text-muted">Automatically generate report cards for students</p>
        </div>
        <div>
            <a href="{{ route('report-cards.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Report Cards
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Student Selection -->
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
                            {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                        </div>
                        <h5 class="mb-1">{{ $student->first_name }} {{ $student->last_name }}</h5>
                        <p class="text-muted mb-0">Student ID: {{ $student->student_id }}</p>
                    </div>
                    
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="h5 text-success mb-0">{{ $student->schoolStandard->name }}</div>
                            <small class="text-muted">Standard</small>
                        </div>
                        <div class="col-6">
                            <div class="h5 text-info mb-0">{{ $student->schoolSection->name }}</div>
                            <small class="text-muted">Section</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Generation Settings -->
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>Generation Settings
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Academic Year</label>
                        <div class="h6 text-primary">{{ $academic_year_id }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Term</label>
                        <div class="h6 text-info">{{ $term }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Auto-calculate</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="autoCalculate" checked>
                            <label class="form-check-label" for="autoCalculate">
                                Automatically calculate grades and percentages
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subject Marks Entry -->
        <div class="col-lg-8">
            <form action="{{ route('report-cards.store') }}" method="POST" id="generateForm">
                @csrf
                <input type="hidden" name="student_id" value="{{ $student->id }}">
                <input type="hidden" name="academic_year_id" value="{{ $academic_year_id }}">
                <input type="hidden" name="school_standard_id" value="{{ $student->school_standard_id }}">
                <input type="hidden" name="school_section_id" value="{{ $student->school_section_id }}">
                <input type="hidden" name="term" value="{{ $term }}">

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-book me-2"></i>Subject Marks Entry
                        </h6>
                        <button type="button" class="btn btn-light btn-sm" onclick="addSubject()">
                            <i class="fas fa-plus me-1"></i>Add Subject
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="subjects-container">
                            <!-- Subject rows will be added here dynamically -->
                        </div>
                        
                        <div class="text-center mt-3">
                            <button type="button" class="btn btn-outline-primary" onclick="addSubject()">
                                <i class="fas fa-plus me-2"></i>Add Another Subject
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>Additional Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="attendance_percentage" class="form-label">Attendance Percentage <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="attendance_percentage" id="attendance_percentage" 
                                               class="form-control @error('attendance_percentage') is-invalid @enderror" 
                                               min="0" max="100" step="0.01" placeholder="0.00" 
                                               value="{{ old('attendance_percentage') }}" required>
                                        <span class="input-group-text">%</span>
                                    </div>
                                    @error('attendance_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="remarks" class="form-label">General Remarks</label>
                                    <textarea name="remarks" id="remarks" class="form-control @error('remarks') is-invalid @enderror" 
                                              rows="3" placeholder="Enter general remarks about the student's performance...">{{ old('remarks') }}</textarea>
                                    @error('remarks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Summary Card -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-calculator me-2"></i>Summary
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-center">
                                    <div class="h4 text-primary mb-0" id="total-subjects">0</div>
                                    <small class="text-muted">Subjects</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <div class="h4 text-success mb-0" id="total-marks">0</div>
                                    <small class="text-muted">Total Marks</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <div class="h4 text-warning mb-0" id="obtained-marks">0</div>
                                    <small class="text-muted">Obtained Marks</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-center">
                                    <div class="h4 text-info mb-0" id="percentage">0%</div>
                                    <small class="text-muted">Percentage</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('report-cards.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <div>
                                <button type="button" class="btn btn-outline-info me-2" onclick="previewReport()">
                                    <i class="fas fa-eye me-2"></i>Preview
                                </button>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-magic me-2"></i>Generate Report Card
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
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

.subject-row {
    border: 1px solid #e3e6f0;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 15px;
    background: #f8f9fc;
    transition: all 0.3s ease;
}

.subject-row:hover {
    border-color: #4e73df;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}

.subject-row .form-control:focus {
    border-color: #4e73df;
    box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
}

.remove-subject {
    color: #e74a3b;
    cursor: pointer;
    transition: color 0.3s ease;
}

.remove-subject:hover {
    color: #c0392b;
}

.card-header {
    border-bottom: none;
}

.summary-card .h4 {
    font-weight: 700;
}
</style>

<script>
let subjectCounter = 0;

document.addEventListener('DOMContentLoaded', function() {
    // Add initial subject row
    addSubject();
});

function addSubject() {
    subjectCounter++;
    const container = document.getElementById('subjects-container');
    
    const subjectRow = document.createElement('div');
    subjectRow.className = 'subject-row';
    subjectRow.id = `subject-${subjectCounter}`;
    
    subjectRow.innerHTML = `
        <div class="row">
            <div class="col-md-1 d-flex align-items-center">
                <span class="badge bg-primary">${subjectCounter}</span>
            </div>
            <div class="col-md-3">
                <label class="form-label">Subject Name <span class="text-danger">*</span></label>
                <input type="text" name="subjects[${subjectCounter}][subject_name]" 
                       class="form-control" placeholder="e.g., Mathematics" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Subject Code</label>
                <input type="text" name="subjects[${subjectCounter}][subject_code]" 
                       class="form-control" placeholder="e.g., MATH101">
            </div>
            <div class="col-md-2">
                <label class="form-label">Total Marks <span class="text-danger">*</span></label>
                <input type="number" name="subjects[${subjectCounter}][total_marks]" 
                       class="form-control total-marks" min="0" step="0.01" 
                       placeholder="100" required onchange="calculateSummary()">
            </div>
            <div class="col-md-2">
                <label class="form-label">Obtained Marks <span class="text-danger">*</span></label>
                <input type="number" name="subjects[${subjectCounter}][obtained_marks]" 
                       class="form-control obtained-marks" min="0" step="0.01" 
                       placeholder="85" required onchange="calculateSummary()">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-outline-danger btn-sm remove-subject" 
                        onclick="removeSubject(${subjectCounter})" title="Remove Subject">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-12">
                <label class="form-label">Subject Remarks</label>
                <textarea name="subjects[${subjectCounter}][remarks]" 
                          class="form-control" rows="2" 
                          placeholder="Enter remarks for this subject..."></textarea>
            </div>
        </div>
    `;
    
    container.appendChild(subjectRow);
    updateSummary();
}

function removeSubject(counter) {
    const subjectRow = document.getElementById(`subject-${counter}`);
    if (subjectRow) {
        subjectRow.remove();
        updateSummary();
    }
}

function calculateSummary() {
    updateSummary();
}

function updateSummary() {
    const totalMarksInputs = document.querySelectorAll('.total-marks');
    const obtainedMarksInputs = document.querySelectorAll('.obtained-marks');
    
    let totalSubjects = totalMarksInputs.length;
    let totalMarks = 0;
    let obtainedMarks = 0;
    
    totalMarksInputs.forEach(input => {
        if (input.value) {
            totalMarks += parseFloat(input.value) || 0;
        }
    });
    
    obtainedMarksInputs.forEach(input => {
        if (input.value) {
            obtainedMarks += parseFloat(input.value) || 0;
        }
    });
    
    const percentage = totalMarks > 0 ? ((obtainedMarks / totalMarks) * 100).toFixed(2) : 0;
    
    document.getElementById('total-subjects').textContent = totalSubjects;
    document.getElementById('total-marks').textContent = totalMarks.toFixed(2);
    document.getElementById('obtained-marks').textContent = obtainedMarks.toFixed(2);
    document.getElementById('percentage').textContent = percentage + '%';
}

function previewReport() {
    // Implement preview functionality
    alert('Preview functionality will be implemented');
}

// Form validation
document.getElementById('generateForm').addEventListener('submit', function(e) {
    const subjects = document.querySelectorAll('.subject-row');
    if (subjects.length === 0) {
        e.preventDefault();
        alert('Please add at least one subject.');
        return;
    }
    
    // Validate all required fields
    const requiredFields = this.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        alert('Please fill in all required fields.');
    }
});
</script>
@endsection
