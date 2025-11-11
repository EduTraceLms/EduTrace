@extends('layouts.app')

@section('title', 'Edit Report Card - ' . $reportCard->student->first_name . ' ' . $reportCard->student->last_name)

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-edit me-2"></i>Edit Report Card
            </h1>
            <p class="text-muted">{{ $reportCard->student->first_name }} {{ $reportCard->student->last_name }} - {{ $reportCard->term }}</p>
        </div>
        <div>
            <a href="{{ route('report-cards.show', $reportCard) }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-eye me-2"></i>View Report Card
            </a>
            <a href="{{ route('report-cards.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Report Cards
            </a>
        </div>
    </div>

    <form action="{{ route('report-cards.update', $reportCard) }}" method="POST" id="reportCardForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Basic Information -->
            <div class="col-lg-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>Basic Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="student_id" class="form-label">Student <span class="text-danger">*</span></label>
                            <select name="student_id" id="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                                <option value="">Select Student</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" {{ (old('student_id', $reportCard->student_id) == $student->id ? 'selected' : '') }}>
                                        {{ $student->first_name }} {{ $student->last_name }} ({{ $student->student_id }})
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="academic_year_id" class="form-label">Academic Year <span class="text-danger">*</span></label>
                            <select name="academic_year_id" id="academic_year_id" class="form-select @error('academic_year_id') is-invalid @enderror" required>
                                <option value="">Select Academic Year</option>
                                @foreach($academicYears as $year)
                                    <option value="{{ $year->id }}" {{ (old('academic_year_id', $reportCard->academic_year_id) == $year->id ? 'selected' : '') }}>
                                        {{ $year->year }}
                                    </option>
                                @endforeach
                            </select>
                            @error('academic_year_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="school_standard_id" class="form-label">Standard <span class="text-danger">*</span></label>
                            <select name="school_standard_id" id="school_standard_id" class="form-select @error('school_standard_id') is-invalid @enderror" required>
                                <option value="">Select Standard</option>
                                @foreach($standards as $standard)
                                    <option value="{{ $standard->id }}" {{ (old('school_standard_id', $reportCard->school_standard_id) == $standard->id ? 'selected' : '') }}>
                                        {{ $standard->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('school_standard_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="school_section_id" class="form-label">Section <span class="text-danger">*</span></label>
                            <select name="school_section_id" id="school_section_id" class="form-select @error('school_section_id') is-invalid @enderror" required>
                                <option value="">Select Section</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}" {{ (old('school_section_id', $reportCard->school_section_id) == $section->id ? 'selected' : '') }}>
                                        {{ $section->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('school_section_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="term" class="form-label">Term <span class="text-danger">*</span></label>
                            <input type="text" name="term" id="term" class="form-control @error('term') is-invalid @enderror" 
                                   placeholder="e.g., First Term, Second Term, Final Exam" 
                                   value="{{ old('term', $reportCard->term) }}" required>
                            @error('term')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="attendance_percentage" class="form-label">Attendance Percentage <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="attendance_percentage" id="attendance_percentage" 
                                       class="form-control @error('attendance_percentage') is-invalid @enderror" 
                                       min="0" max="100" step="0.01" placeholder="0.00" 
                                       value="{{ old('attendance_percentage', $reportCard->attendance_percentage) }}" required>
                                <span class="input-group-text">%</span>
                            </div>
                            @error('attendance_percentage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="draft" {{ (old('status', $reportCard->status) == 'draft' ? 'selected' : '') }}>Draft</option>
                                <option value="active" {{ (old('status', $reportCard->status) == 'active' ? 'selected' : '') }}>Active</option>
                                <option value="inactive" {{ (old('status', $reportCard->status) == 'inactive' ? 'selected' : '') }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="remarks" class="form-label">General Remarks</label>
                            <textarea name="remarks" id="remarks" class="form-control @error('remarks') is-invalid @enderror" 
                                      rows="3" placeholder="Enter general remarks about the student's performance...">{{ old('remarks', $reportCard->remarks) }}</textarea>
                            @error('remarks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subject Marks -->
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-book me-2"></i>Subject Marks
                        </h6>
                        <button type="button" class="btn btn-light btn-sm" onclick="addSubject()">
                            <i class="fas fa-plus me-1"></i>Add Subject
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="subjects-container">
                            <!-- Subject rows will be populated here -->
                        </div>
                        
                        <div class="text-center mt-3">
                            <button type="button" class="btn btn-outline-primary" onclick="addSubject()">
                                <i class="fas fa-plus me-2"></i>Add Another Subject
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Summary Card -->
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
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
            </div>
        </div>

        <!-- Form Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('report-cards.show', $reportCard) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <div>
                                <button type="button" class="btn btn-outline-info me-2" onclick="previewReport()">
                                    <i class="fas fa-eye me-2"></i>Preview
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Update Report Card
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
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
    // Load existing subjects
    loadExistingSubjects();
    
    // Auto-fill standard and section when student is selected
    document.getElementById('student_id').addEventListener('change', function() {
        const studentId = this.value;
        if (studentId) {
            // You can implement AJAX call here to get student's standard and section
        }
    });
});

function loadExistingSubjects() {
    const existingSubjects = @json($reportCard->reportCardSubjects);
    
    if (existingSubjects.length > 0) {
        existingSubjects.forEach((subject, index) => {
            addSubject(subject);
        });
    } else {
        addSubject();
    }
}

function addSubject(subjectData = null) {
    subjectCounter++;
    const container = document.getElementById('subjects-container');
    
    const subjectRow = document.createElement('div');
    subjectRow.className = 'subject-row';
    subjectRow.id = `subject-${subjectCounter}`;
    
    const subjectName = subjectData ? subjectData.subject_name : '';
    const subjectCode = subjectData ? subjectData.subject_code : '';
    const totalMarks = subjectData ? subjectData.total_marks : '';
    const obtainedMarks = subjectData ? subjectData.obtained_marks : '';
    const remarks = subjectData ? subjectData.remarks : '';
    
    subjectRow.innerHTML = `
        <div class="row">
            <div class="col-md-1 d-flex align-items-center">
                <span class="badge bg-primary">${subjectCounter}</span>
            </div>
            <div class="col-md-3">
                <label class="form-label">Subject Name <span class="text-danger">*</span></label>
                <input type="text" name="subjects[${subjectCounter}][subject_name]" 
                       class="form-control" placeholder="e.g., Mathematics" 
                       value="${subjectName}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Subject Code</label>
                <input type="text" name="subjects[${subjectCounter}][subject_code]" 
                       class="form-control" placeholder="e.g., MATH101" 
                       value="${subjectCode}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Total Marks <span class="text-danger">*</span></label>
                <input type="number" name="subjects[${subjectCounter}][total_marks]" 
                       class="form-control total-marks" min="0" step="0.01" 
                       placeholder="100" value="${totalMarks}" required onchange="calculateSummary()">
            </div>
            <div class="col-md-2">
                <label class="form-label">Obtained Marks <span class="text-danger">*</span></label>
                <input type="number" name="subjects[${subjectCounter}][obtained_marks]" 
                       class="form-control obtained-marks" min="0" step="0.01" 
                       placeholder="85" value="${obtainedMarks}" required onchange="calculateSummary()">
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
                          placeholder="Enter remarks for this subject...">${remarks}</textarea>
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
document.getElementById('reportCardForm').addEventListener('submit', function(e) {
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
