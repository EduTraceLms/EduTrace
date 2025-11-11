@extends('layouts.app')

@section('content')
<style>
    :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --accent-color: #e74c3c;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --light-bg: #f8f9fa;
            --dark-text: #2c3e50;
            --light-text: #7f8c8d;
            --border-color: #e1e5e9;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: var(--dark-text);
            line-height: 1.6;
        }
        
        .lms-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1rem 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .school-logo {
            height: 50px;
        }
        
        .profile-header {
            background-color: white;
            border-radius: 10px;
            padding: 2rem;
            margin-top: 1rem;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            border-left: 5px solid var(--primary-color);
        }
        
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 5px solid white;
            object-fit: cover;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .section-title {
            color: var(--secondary-color);
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .card {
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 20px;
            height: 100%;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
            padding: 12px 20px;
        }
        
        .badge-lms {
            background-color: var(--primary-color);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        
        .progress {
            height: 8px;
            border-radius: 10px;
        }
        
        .skill-item {
            margin-bottom: 15px;
        }
        
        .dynamic-content {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
        
        .nav-tabs .nav-link {
            color: var(--light-text);
            font-weight: 500;
            border: none;
            padding: 10px 20px;
        }
        
        .nav-tabs .nav-link.active {
            color: var(--primary-color);
            border-bottom: 3px solid var(--primary-color);
            background-color: transparent;
        }
        
        .activity-item {
            padding: 10px 0;
            border-bottom: 1px solid var(--border-color);
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .stats-card {
            text-align: center;
            padding: 15px;
            border-left: 4px solid var(--primary-color);
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .stats-label {
            color: var(--light-text);
            font-size: 0.9rem;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
        }
        
        .toggle-btn {
            background-color: var(--light-bg);
            border: 1px solid #ddd;
            padding: 5px 15px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .toggle-btn.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .course-card {
            border-left: 4px solid var(--primary-color);
        }
        
        .assignment-item {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            background-color: var(--light-bg);
            border-left: 4px solid var(--warning-color);
        }
        
        .assignment-item.done {
            border-left: 4px solid var(--success-color);
        }
        
        .grade-badge {
            font-size: 0.9rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
        
        .attendance-present {
            color: var(--success-color);
        }
        
        .attendance-absent {
            color: var(--accent-color);
        }
        
        .lms-footer {
            background-color: var(--secondary-color);
            color: white;
            padding: 20px 0;
            margin-top: 40px;
        }
        
        .quick-links {
            list-style: none;
            padding: 0;
        }
        
        .quick-links li {
            margin-bottom: 8px;
        }
        
        .quick-links a {
            color: #ddd;
            text-decoration: none;
        }
        
        .quick-links a:hover {
            color: white;
        }
        
        .timetable-day {
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .timetable-item {
            padding: 8px 0;
            border-bottom: 1px dashed var(--border-color);
        }
        
        @media (max-width: 768px) {
            .profile-img {
                width: 120px;
                height: 120px;
            }
        }
</style>
    <!-- Main Content -->
        <!-- Profile Header -->
         
        <div class="profile-header">
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                    <img src="{{ $student->photo ? asset('storage/' . $student->photo) : asset('assets/avathar.jpg') }}" alt="Student Photo" class="profile-img">
                </div>
                
                <div class="col-md-8">
                <p class="mb-1 text-end">
                    @if(isset($student->status))
                        @if($student->status == 1)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    @else
                        -
                    @endif
                </p>
                    <h1 class="mb-1">
                        {{ isset($student->first_name) ? ucfirst(strtolower($student->first_name)) : '-' }}
                        @if(!empty($student->middle_name))
                            {{ ucfirst(strtolower($student->middle_name)) }}
                        @endif
                        {{ isset($student->last_name) ? ucfirst(strtolower($student->last_name)) : '' }}
                    </h1>
                    <p class="mb-2 text-muted">
                        Grade {{ $student->class ?? '-' }}, Section {{ $student->section ?? '-' }} 
                        | Admission No: {{ $student->admission_no ?? '-' }}
                    </p>
                    <p class
                    <p class="mb-1">
                        <i class="fas fa-calendar-alt me-2"></i>
                        Enrollment Date: 
                        {{ $student->enrollment_date ? \Carbon\Carbon::parse($student->enrollment_date)->format('F d, Y') : '-' }}
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-envelope me-2"></i> 
                        {{ $student->email ?? '-' }}
                    </p>
                    
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Student Information -->
            <div class="col-md-12 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> Student Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Left Column (First 8 fields) -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong><i class="fas fa-calendar me-2"></i>Date of Birth:</strong> 
                                    {{ $student->dob ? \Carbon\Carbon::parse($student->dob)->format('F d, Y') : '-' }}
                                </div>
                                <div class="mb-3">
                                    <strong><i class="fas fa-venus-mars me-2"></i>Gender:</strong> 
                                    {{ $student->gender ?? '-' }}
                                </div>
                                <div class="mb-3">
                                    <strong><i class="fas fa-tint me-2"></i>Blood Group:</strong>
                                    {{ $student->blood_group ?? '-' }}
                                </div>
                                <div class="mb-3">
                                    <strong><i class="fas fa-praying-hands me-2"></i>Religion:</strong>
                                    {{ $student->religion ?? '-' }}
                                </div>
                                <div class="mb-3">
                                    <strong><i class="fas fa-users me-2"></i>Category:</strong>
                                    {{ $student->category ?? '-' }}
                                </div>
                                <div class="mb-3">
                                    <strong><i class="fas fa-flag me-2"></i>Nationality:</strong>
                                    {{ $student->nationality ?? '-' }}
                                </div>
                                <div class="mb-3">
                                    <strong><i class="fas fa-id-badge me-2"></i>Aadhaar No:</strong>
                                    {{ $student->aadhar_no ?? '-' }}
                                </div>
                                <div class="mb-3">
                                    <strong><i class="fas fa-certificate me-2"></i>Birth Certificate No:</strong>
                                    {{ $student->birth_certificate_no ?? '-' }}
                                </div>
                            </div>
                            <!-- Right Column (Next 8 fields) -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong><i class="fas fa-phone me-2"></i>Phone:</strong> 
                                    {{ $student->phone_number ?? '-' }}
                                </div>
                                <div class="mb-3">
                                    <strong><i class="fas fa-phone-alt me-2"></i>Alt. Phone:</strong>
                                    {{ $student->alt_phone_number ?? '-' }}
                                </div>
                                <div class="mb-3">
                                    <strong><i class="fas fa-envelope me-2"></i>Email:</strong>
                                    {{ $student->email ?? '-' }}
                                </div>
                                <div class="mb-3">
                                    <strong><i class="fas fa-map-marker-alt me-2"></i>Address:</strong> 
                                    {{ $student->address ?? '-' }}
                                    @if($student->city || $student->state || $student->pincode)
                                        <br>
                                        <small>
                                            {{ $student->city ?? '' }}{{ $student->city && $student->state ? ', ' : '' }}{{ $student->state ?? '' }}{{ $student->pincode ? ' - ' . $student->pincode : '' }}
                                        </small>
                                    @endif
                                    @if($student->country)
                                        <br>
                                        <small>{{ $student->country }}</small>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <strong><i class="fas fa-school me-2"></i>Previous School:</strong>
                                    {{ $student->previous_school ?? '-' }}
                                </div>
                                <div class="mb-3">
                                    <strong><i class="fas fa-language me-2"></i>Medium of Instruction:</strong>
                                    {{ $student->medium_of_instruction ?? '-' }}
                                </div>
                                <div class="mb-3">
                                    <strong><i class="fas fa-stream me-2"></i>Stream:</strong>
                                    {{ $student->stream ?? '-' }}
                                </div>
                                <div class="mb-3">
                                    <strong><i class="fas fa-home me-2"></i>House:</strong>
                                    {{ $student->house ?? '-' }}
                                </div>
                            </div>
                        </div>
                        <!-- Other Details -->
                        <hr>
                        <div class="mb-0">
                            <strong><i class="fas fa-clock me-2"></i>Created At:</strong>
                            {{ $student->created_at ? \Carbon\Carbon::parse($student->created_at)->format('F d, Y h:i A') : '-' }}
                            <br>
                            <strong><i class="fas fa-sync-alt me-2"></i>Updated At:</strong>
                            {{ $student->updated_at ? \Carbon\Carbon::parse($student->updated_at)->format('F d, Y h:i A') : '-' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Father Details -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="fas fa-user-tie me-2"></i>Father's Details</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <strong>Name:</strong> {{ $student->father_name ?? '-' }}
                        </div>
                        <div class="mb-2">
                            <strong>Phone:</strong> {{ $student->father_phone ?? '-' }}
                        </div>
                        <div class="mb-2">
                            <strong>Email:</strong> {{ $student->father_email ?? '-' }}
                        </div>
                        <div class="mb-2">
                            <strong>Occupation:</strong> {{ $student->father_occupation ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mother Details -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="fas fa-user-tie me-2"></i>Mother's Details</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <strong>Name:</strong> {{ $student->mother_name ?? '-' }}
                        </div>
                        <div class="mb-2">
                            <strong>Phone:</strong> {{ $student->mother_phone ?? '-' }}
                        </div>
                        <div class="mb-2">
                            <strong>Email:</strong> {{ $student->mother_email ?? '-' }}
                        </div>
                        <div class="mb-2">
                            <strong>Occupation:</strong> {{ $student->mother_occupation ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Guardian Details -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="fas fa-user-friends me-2"></i>Guardian Details</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <strong>Name:</strong> {{ $student->guardian_name ?? '-' }}
                        </div>
                        <div class="mb-2">
                            <strong>Relation:</strong> {{ $student->guardian_relation ?? '-' }}
                        </div>
                        <div class="mb-2">
                            <strong>Phone:</strong> {{ $student->guardian_phone ?? '-' }}
                        </div>
                        <div class="mb-2">
                            <strong>Email:</strong> {{ $student->guardian_email ?? '-' }}
                        </div>
                        <div class="mb-2">
                            <strong>Address:</strong> {{ $student->guardian_address ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Emergency Contact Details -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-warning text-white">
                        <h6 class="mb-0"><i class="fas fa-user-shield me-2"></i>Emergency Contact</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <strong>Name:</strong> {{ $student->emergency_contact_name ?? '-' }}
                        </div>
                        <div class="mb-2">
                            <strong>Relation:</strong> {{ $student->emergency_contact_relation ?? '-' }}
                        </div>
                        <div class="mb-2">
                            <strong>Phone:</strong> {{ $student->emergency_contact_phone ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-warning text-white">
                        <h6 class="mb-0"><i class="fas fa-user-shield me-2"></i>Documents</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li>
                                Aadhaar Card: 
                                @if($student->aadhar_card_copy)
                                    <a href="{{ asset('storage/' . $student->aadhar_card_copy) }}" target="_blank">View</a>
                                @else
                                    <span class="text-muted">Not Uploaded</span>
                                @endif
                            </li>
                            <li>
                                Birth Certificate: 
                                @if($student->birth_certificate_copy)
                                    <a href="{{ asset('storage/' . $student->birth_certificate_copy) }}" target="_blank">View</a>
                                @else
                                    <span class="text-muted">Not Uploaded</span>
                                @endif
                            </li>
                            <li>
                                Transfer Certificate: 
                                @if($student->transfer_certificate_copy)
                                    <a href="{{ asset('storage/' . $student->transfer_certificate_copy) }}" target="_blank">View</a>
                                @else
                                    <span class="text-muted">Not Uploaded</span>
                                @endif
                            </li>
                            <li>
                                Report Card: 
                                @if($student->report_card_copy)
                                    <a href="{{ asset('storage/' . $student->report_card_copy) }}" target="_blank">View</a>
                                @else
                                    <span class="text-muted">Not Uploaded</span>
                                @endif
                            </li>
                            <li>
                                Address Proof: 
                                @if($student->address_proof_copy)
                                    <a href="{{ asset('storage/' . $student->address_proof_copy) }}" target="_blank">View</a>
                                @else
                                    <span class="text-muted">Not Uploaded</span>
                                @endif
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-warning text-white">
                        <h6 class="mb-0"><i class="fas fa-notes-medical me-2"></i>Other Details</h6>
                    </div>
                    <div class="card-body">
                    <hr>
                        <div class="mb-2">
                            <strong>Medical Conditions:</strong> {{ $student->medical_conditions ?? '-' }}
                        </div>
                        <div class="mb-3">
                            <strong>Disability Status:</strong> {{ $student->disability_status ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    </script>
    @endsection
