<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #6f42c1;
            --success-color: #1cc88a;
        }
        
        body {
            background-color: #f8f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #5a5c69;
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 0.3rem;
            color: #4e73df;
        }
        
        .form-control, .form-select {
            border-radius: 0.5rem;
            border: 1px solid #d1d3e2;
            padding: 0.6rem 0.75rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        .section-header {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            padding: 0.8rem 1.2rem;
            border-radius: 0.5rem;
            margin: 1.5rem 0 1.2rem 0;
            font-weight: 600;
            display: flex;
            align-items: center;
            box-shadow: 0 0.15rem 1.75rem rgba(58, 59, 69, 0.15);
        }
        
        .section-header i {
            margin-right: 0.5rem;
            font-size: 1.2rem;
        }
        
        .is-invalid {
            border-color: #e74a3b;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23e74a3b'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23e74a3b' stroke='none'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }
        
        .is-valid {
            border-color: #1cc88a;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%231cc88a' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right calc(0.375em + 0.1875rem) center;
            background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        }
        
        .invalid-feedback, .valid-feedback {
            display: block;
            font-size: 0.85rem;
        }
        
        .card {
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            border: none;
        }
        
        .btn {
            border-radius: 0.5rem;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border: none;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #224abe 0%, #4e73df 100%);
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        
        .btn-outline-primary {
            color: #4e73df;
            border-color: #4e73df;
        }
        
        .btn-outline-primary:hover {
            background-color: #4e73df;
            color: white;
        }
        
        .required-field::after {
            content: "*";
            color: #e74a3b;
            margin-left: 0.2rem;
        }
        
        .form-text {
            font-size: 0.8rem;
            color: #858796;
        }
        
        .step-progress {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .step-progress::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 6px;
            background: #e9ecef;
            transform: translateY(-50%);
            z-index: 1;
            border-radius: 3px;
        }
        
        .progress-bar {
            position: absolute;
            top: 50%;
            left: 0;
            height: 6px;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            transform: translateY(-50%);
            z-index: 2;
            transition: width 0.5s ease;
            border-radius: 3px;
        }
        
        .step {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            position: relative;
            z-index: 3;
            color: #858796;
            transition: all 0.3s ease;
        }
        
        .step.active {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            transform: scale(1.1);
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        .step.completed {
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
            color: white;
        }
        
        .step-label {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            margin-top: 0.5rem;
            white-space: nowrap;
            font-size: 0.8rem;
            color: #858796;
            font-weight: 600;
        }
        
        .step-container {
            position: relative;
            text-align: center;
            flex: 1;
        }
        
        .form-step {
            display: none;
        }
        
        .form-step.active {
            display: block;
            animation: fadeIn 0.5s;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .navigation-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e3e6f0;
        }
        
        .address-toggle {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .same-address-label {
            margin-left: 0.5rem;
            font-weight: 500;
            color: #4e73df;
            cursor: pointer;
        }
        
        .header-container {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            padding: 1.5rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 1rem 1rem;
            box-shadow: 0 0.15rem 1.75rem rgba(58, 59, 69, 0.15);
        }
        
        .form-section {
            background-color: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 0.15rem 1.75rem rgba(58, 59, 69, 0.1);
        }
        
        .form-title {
            font-weight: 700;
            color: white;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }
        
        .form-subtitle {
            color: rgba(255, 255, 255, 0.8);
        }
    </style>
</head>
<body>
    <div class="header-container">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="form-title"><i class="fas fa-user-graduate me-2"></i>Student Registration Form</h1>
                    <p class="form-subtitle">Please complete all steps to register a new student</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('students.index') }}" class="btn btn-light"><i class="fas fa-arrow-left me-2"></i>Back to List</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-5">
        <!-- Progress Steps -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="step-progress">
                    <div class="progress-bar" id="progress-bar"></div>
                    <div class="step-container">
                        <div class="step active" id="step-1">1</div>
                        <div class="step-label">Basic Info</div>
                    </div>
                    <div class="step-container">
                        <div class="step" id="step-2">2</div>
                        <div class="step-label">Personal</div>
                    </div>
                    <div class="step-container">
                        <div class="step" id="step-3">3</div>
                        <div class="step-label">Address</div>
                    </div>
                    <div class="step-container">
                        <div class="step" id="step-4">4</div>
                        <div class="step-label">Academic</div>
                    </div>
                    <div class="step-container">
                        <div class="step" id="step-5">5</div>
                        <div class="step-label">Family</div>
                    </div>
                    <div class="step-container">
                        <div class="step" id="step-6">6</div>
                        <div class="step-label">Medical & Docs</div>
                    </div>
                </div>

                <form method="POST" action="#" enctype="multipart/form-data" id="studentForm" novalidate>
                    <!-- Step 1: Basic Information -->
                    <div class="form-step active" id="form-step-1">
                        <div class="section-header">
                            <i class="fas fa-id-card"></i> Basic Information
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label required-field">Admission No</label>
                                <input type="text" name="admission_no" class="form-control" value="" required>
                                <div class="invalid-feedback">Please provide a valid admission number.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Registration No</label>
                                <input type="text" name="registration_no" class="form-control" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label required-field">Enrollment Date</label>
                                <input type="date" name="enrollment_date" class="form-control" value="" required>
                                <div class="invalid-feedback">Please select an enrollment date.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="1" selected>Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="navigation-buttons">
                            <div></div> <!-- Empty div for spacing -->
                            <button type="button" class="btn btn-primary next-step" data-next="2">Next <i class="fas fa-arrow-right ms-2"></i></button>
                        </div>
                    </div>

                    <!-- Step 2: Personal Details -->
                    <div class="form-step" id="form-step-2">
                        <div class="section-header">
                            <i class="fas fa-user"></i> Personal Details
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label required-field">First Name</label>
                                <input type="text" name="first_name" class="form-control" value="" required>
                                <div class="invalid-feedback">Please provide a first name.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Middle Name</label>
                                <input type="text" name="middle_name" class="form-control" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label required-field">Last Name</label>
                                <input type="text" name="last_name" class="form-control" value="" required>
                                <div class="invalid-feedback">Please provide a last name.</div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label required-field">Gender</label>
                                <select name="gender" class="form-select" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                                <div class="invalid-feedback">Please select a gender.</div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label required-field">Date of Birth</label>
                                <input type="date" name="dob" class="form-control" value="" required>
                                <div class="invalid-feedback">Please select a date of birth.</div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Blood Group</label>
                                <select name="blood_group" class="form-select">
                                    <option value="">Select Blood Group</option>
                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Religion</label>
                                <input type="text" name="religion" class="form-control" value="">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Category</label>
                                <input type="text" name="category" class="form-control" value="">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Nationality</label>
                                <input type="text" name="nationality" class="form-control" value="Indian">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Aadhar No</label>
                                <input type="text" name="aadhar_no" class="form-control" value="" pattern="[0-9]{12}">
                                <div class="invalid-feedback">Please provide a valid 12-digit Aadhar number.</div>
                                <div class="form-text">12 digits without spaces</div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Birth Certificate No</label>
                                <input type="text" name="birth_certificate_no" class="form-control" value="">
                            </div>
                        </div>

                        <div class="navigation-buttons">
                            <button type="button" class="btn btn-outline-primary prev-step" data-prev="1"><i class="fas fa-arrow-left me-2"></i>Previous</button>
                            <button type="button" class="btn btn-primary next-step" data-next="3">Next <i class="fas fa-arrow-right ms-2"></i></button>
                        </div>
                    </div>

                    <!-- Step 3: Address Information -->
                    <div class="form-step" id="form-step-3">
                        <div class="section-header">
                            <i class="fas fa-address-book"></i> Address Information
                        </div>
                        
                        <div class="form-section">
                            <h5 class="mb-3"><i class="fas fa-house-user me-2 text-primary"></i>Permanent Address</h5>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="permanent_address" class="form-control" value="">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">City</label>
                                    <input type="text" name="permanent_city" class="form-control" value="">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">State</label>
                                    <input type="text" name="permanent_state" class="form-control" value="">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Pincode</label>
                                    <input type="text" name="permanent_pincode" class="form-control" value="" pattern="[0-9]{6}">
                                    <div class="invalid-feedback">Please provide a valid 6-digit pincode.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Country</label>
                                    <input type="text" name="permanent_country" class="form-control" value="India">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <div class="address-toggle">
                                <input type="checkbox" id="same-address" class="form-check-input">
                                <label for="same-address" class="same-address-label">Correspondence address is same as permanent address</label>
                            </div>
                            
                            <h5 class="mb-3"><i class="fas fa-envelope me-2 text-primary"></i>Correspondence Address</h5>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="correspondence_address" class="form-control" value="">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">City</label>
                                    <input type="text" name="correspondence_city" class="form-control" value="">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">State</label>
                                    <input type="text" name="correspondence_state" class="form-control" value="">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Pincode</label>
                                    <input type="text" name="correspondence_pincode" class="form-control" value="" pattern="[0-9]{6}">
                                    <div class="invalid-feedback">Please provide a valid 6-digit pincode.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Country</label>
                                    <input type="text" name="correspondence_country" class="form-control" value="India">
                                </div>
                            </div>
                        </div>

                        <div class="navigation-buttons">
                            <button type="button" class="btn btn-outline-primary prev-step" data-prev="2"><i class="fas fa-arrow-left me-2"></i>Previous</button>
                            <button type="button" class="btn btn-primary next-step" data-next="4">Next <i class="fas fa-arrow-right ms-2"></i></button>
                        </div>
                    </div>

                    <!-- Step 4: Academic Information -->
                    <div class="form-step" id="form-step-4">
                        <div class="section-header">
                            <i class="fas fa-graduation-cap"></i> Academic Information
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label required-field">Class</label>
                                <input type="text" name="class" class="form-control" value="" required>
                                <div class="invalid-feedback">Please provide a class.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Section</label>
                                <input type="text" name="section" class="form-control" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Previous School</label>
                                <input type="text" name="previous_school" class="form-control" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Medium</label>
                                <input type="text" name="medium_of_instruction" class="form-control" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Stream</label>
                                <input type="text" name="stream" class="form-control" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">House</label>
                                <input type="text" name="house" class="form-control" value="">
                            </div>
                        </div>

                        <div class="navigation-buttons">
                            <button type="button" class="btn btn-outline-primary prev-step" data-prev="3"><i class="fas fa-arrow-left me-2"></i>Previous</button>
                            <button type="button" class="btn btn-primary next-step" data-next="5">Next <i class="fas fa-arrow-right ms-2"></i></button>
                        </div>
                    </div>

                    <!-- Step 5: Parent/Guardian Information -->
                    <div class="form-step" id="form-step-5">
                        <div class="section-header">
                            <i class="fas fa-users"></i> Parent/Guardian Information
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Father Name</label>
                                <input type="text" name="father_name" class="form-control" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Father Phone</label>
                                <input type="text" name="father_phone" class="form-control" value="" pattern="[0-9]{10}">
                                <div class="invalid-feedback">Please provide a valid 10-digit phone number.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Father Email</label>
                                <input type="email" name="father_email" class="form-control" value="">
                                <div class="invalid-feedback">Please provide a valid email address.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Father Occupation</label>
                                <input type="text" name="father_occupation" class="form-control" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mother Name</label>
                                <input type="text" name="mother_name" class="form-control" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mother Phone</label>
                                <input type="text" name="mother_phone" class="form-control" value="" pattern="[0-9]{10}">
                                <div class="invalid-feedback">Please provide a valid 10-digit phone number.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mother Email</label>
                                <input type="email" name="mother_email" class="form-control" value="">
                                <div class="invalid-feedback">Please provide a valid email address.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mother Occupation</label>
                                <input type="text" name="mother_occupation" class="form-control" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Guardian Name</label>
                                <input type="text" name="guardian_name" class="form-control" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Guardian Relation</label>
                                <input type="text" name="guardian_relation" class="form-control" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Guardian Phone</label>
                                <input type="text" name="guardian_phone" class="form-control" value="" pattern="[0-9]{10}">
                                <div class="invalid-feedback">Please provide a valid 10-digit phone number.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Guardian Email</label>
                                <input type="email" name="guardian_email" class="form-control" value="">
                                <div class="invalid-feedback">Please provide a valid email address.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Guardian Address</label>
                                <input type="text" name="guardian_address" class="form-control" value="">
                            </div>
                        </div>

                        <div class="navigation-buttons">
                            <button type="button" class="btn btn-outline-primary prev-step" data-prev="4"><i class="fas fa-arrow-left me-2"></i>Previous</button>
                            <button type="button" class="btn btn-primary next-step" data-next="6">Next <i class="fas fa-arrow-right ms-2"></i></button>
                        </div>
                    </div>

                    <!-- Step 6: Medical & Documents -->
                    <div class="form-step" id="form-step-6">
                        <div class="section-header">
                            <i class="fas fa-heartbeat"></i> Medical & Emergency Information
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Medical Conditions</label>
                                <textarea name="medical_conditions" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Disability Status</label>
                                <input type="text" name="disability_status" class="form-control" value="">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Emergency Contact Name</label>
                                <input type="text" name="emergency_contact_name" class="form-control" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Emergency Contact Relation</label>
                                <input type="text" name="emergency_contact_relation" class="form-control" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Emergency Contact Phone</label>
                                <input type="text" name="emergency_contact_phone" class="form-control" value="" pattern="[0-9]{10}">
                                <div class="invalid-feedback">Please provide a valid 10-digit phone number.</div>
                            </div>
                        </div>

                        <div class="section-header mt-4">
                            <i class="fas fa-file-upload"></i> Document Uploads
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Photo</label>
                                <input type="file" name="photo" class="form-control" accept="image/*">
                                <div class="form-text">JPG, PNG (Max 2MB)</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Aadhar Card Copy</label>
                                <input type="file" name="aadhar_card_copy" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                <div class="form-text">PDF, JPG, PNG (Max 2MB)</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Birth Certificate Copy</label>
                                <input type="file" name="birth_certificate_copy" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                <div class="form-text">PDF, JPG, PNG (Max 2MB)</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Transfer Certificate Copy</label>
                                <input type="file" name="transfer_certificate_copy" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                <div class="form-text">PDF, JPG, PNG (Max 2MB)</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Report Card Copy</label>
                                <input type="file" name="report_card_copy" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                <div class="form-text">PDF, JPG, PNG (Max 2MB)</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Address Proof Copy</label>
                                <input type="file" name="address_proof_copy" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                <div class="form-text">PDF, JPG, PNG (Max 2MB)</div>
                            </div>
                        </div>

                        <div class="navigation-buttons">
                            <button type="button" class="btn btn-outline-primary prev-step" data-prev="5"><i class="fas fa-arrow-left me-2"></i>Previous</button>
                            <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i>Save Student</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('studentForm');
            const steps = document.querySelectorAll('.form-step');
            const stepIndicators = document.querySelectorAll('.step');
            const progressBar = document.getElementById('progress-bar');
            let currentStep = 1;
            
            // Initialize progress bar
            updateProgressBar();
            
            // Next step button click handler
            document.querySelectorAll('.next-step').forEach(button => {
                button.addEventListener('click', function() {
                    const nextStep = parseInt(this.getAttribute('data-next'));
                    
                    // Validate current step before proceeding
                    if (validateStep(currentStep)) {
                        goToStep(nextStep);
                    } else {
                        // Scroll to first invalid field in current step
                        const firstInvalid = document.querySelector(`#form-step-${currentStep} .is-invalid`);
                        if (firstInvalid) {
                            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    }
                });
            });
            
            // Previous step button click handler
            document.querySelectorAll('.prev-step').forEach(button => {
                button.addEventListener('click', function() {
                    const prevStep = parseInt(this.getAttribute('data-prev'));
                    goToStep(prevStep);
                });
            });
            
            // Go to specific step
            function goToStep(step) {
                // Hide all steps
                steps.forEach(s => s.classList.remove('active'));
                
                // Show the target step
                document.getElementById(`form-step-${step}`).classList.add('active');
                
                // Update step indicators
                stepIndicators.forEach(indicator => {
                    indicator.classList.remove('active', 'completed');
                });
                
                for (let i = 1; i <= step; i++) {
                    if (i < step) {
                        document.getElementById(`step-${i}`).classList.add('completed');
                    } else {
                        document.getElementById(`step-${i}`).classList.add('active');
                    }
                }
                
                currentStep = step;
                updateProgressBar();
                
                // Scroll to top of form
                document.querySelector('.card-body').scrollIntoView({ behavior: 'smooth' });
            }
            
            // Update progress bar width
            function updateProgressBar() {
                const totalSteps = stepIndicators.length;
                const progress = ((currentStep - 1) / (totalSteps - 1)) * 100;
                progressBar.style.width = `${progress}%`;
            }
            
            // Validate all required fields in a step
            function validateStep(step) {
                const stepFields = document.querySelectorAll(`#form-step-${step} [required], #form-step-${step} [pattern], #form-step-${step} [type="email"]`);
                let isValid = true;
                
                stepFields.forEach(field => {
                    if (!validateField(field)) {
                        isValid = false;
                    }
                });
                
                return isValid;
            }
            
            // Validate individual field
            function validateField(field) {
                if (field.hasAttribute('required') && !field.value.trim()) {
                    field.classList.remove('is-valid');
                    field.classList.add('is-invalid');
                    return false;
                }
                
                if (field.type === 'email' && field.value) {
                    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailPattern.test(field.value)) {
                        field.classList.remove('is-valid');
                        field.classList.add('is-invalid');
                        return false;
                    }
                }
                
                if (field.hasAttribute('pattern') && field.value) {
                    const pattern = new RegExp(field.getAttribute('pattern'));
                    if (!pattern.test(field.value)) {
                        field.classList.remove('is-valid');
                        field.classList.add('is-invalid');
                        return false;
                    }
                }
                
                field.classList.remove('is-invalid');
                if (field.value) field.classList.add('is-valid');
                return true;
            }
            
            // Add validation on blur
            const fields = form.querySelectorAll('input, select, textarea');
            fields.forEach(field => {
                if (field.hasAttribute('required') || field.hasAttribute('pattern') || field.type === 'email') {
                    field.addEventListener('blur', function() {
                        validateField(this);
                    });
                }
            });
            
            // Add validation on input for immediate feedback after error
            fields.forEach(field => {
                if (field.hasAttribute('required') || field.hasAttribute('pattern') || field.type === 'email') {
                    field.addEventListener('input', function() {
                        if (this.classList.contains('is-invalid')) {
                            validateField(this);
                        }
                    });
                }
            });
            
            // Form submission validation
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                fields.forEach(field => {
                    if (field.hasAttribute('required') || field.hasAttribute('pattern') || field.type === 'email') {
                        if (!validateField(field)) {
                            isValid = false;
                        }
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    // Go to the first step with error
                    for (let i = 1; i <= 6; i++) {
                        const stepFields = document.querySelectorAll(`#form-step-${i} [required], #form-step-${i} [pattern], #form-step-${i} [type="email"]`);
                        let hasError = false;
                        
                        stepFields.forEach(field => {
                            if (field.classList.contains('is-invalid')) {
                                hasError = true;
                            }
                        });
                        
                        if (hasError) {
                            goToStep(i);
                            break;
                        }
                    }
                    
                    // Scroll to first invalid field
                    const firstInvalid = form.querySelector('.is-invalid');
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });
            
            // Add live validation for phone number fields
            const phoneFields = form.querySelectorAll('input[pattern="[0-9]{10}"]');
            phoneFields.forEach(field => {
                field.addEventListener('input', function() {
                    this.value = this.value.replace(/\D/g, '').slice(0, 10);
                });
            });
            
            // Add live validation for aadhar field
            const aadharField = form.querySelector('input[name="aadhar_no"]');
            if (aadharField) {
                aadharField.addEventListener('input', function() {
                    this.value = this.value.replace(/\D/g, '').slice(0, 12);
                });
            }
            
            // Add live validation for pincode field
            const pincodeFields = form.querySelectorAll('input[pattern="[0-9]{6}"]');
            pincodeFields.forEach(field => {
                field.addEventListener('input', function() {
                    this.value = this.value.replace(/\D/g, '').slice(0, 6);
                });
            });
            
            // Address toggle functionality
            const sameAddressCheckbox = document.getElementById('same-address');
            sameAddressCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    // Copy permanent address values to correspondence address
                    document.querySelector('input[name="correspondence_address"]').value = 
                        document.querySelector('input[name="permanent_address"]').value;
                    
                    document.querySelector('input[name="correspondence_city"]').value = 
                        document.querySelector('input[name="permanent_city"]').value;
                    
                    document.querySelector('input[name="correspondence_state"]').value = 
                        document.querySelector('input[name="permanent_state"]').value;
                    
                    document.querySelector('input[name="correspondence_pincode"]').value = 
                        document.querySelector('input[name="permanent_pincode"]').value;
                    
                    document.querySelector('input[name="correspondence_country"]').value = 
                        document.querySelector('input[name="permanent_country"]').value;
                    
                    // Disable correspondence address fields
                    document.querySelectorAll('#form-step-3 .form-section:last-child input').forEach(input => {
                        input.setAttribute('readonly', 'readonly');
                        input.style.backgroundColor = '#f8f9fc';
                    });
                } else {
                    // Enable correspondence address fields
                    document.querySelectorAll('#form-step-3 .form-section:last-child input').forEach(input => {
                        input.removeAttribute('readonly');
                        input.style.backgroundColor = '';
                    });
                }
            });
            
            // Validate permanent address fields when they change if checkbox is checked
            const permanentAddressFields = document.querySelectorAll('#form-step-3 .form-section:first-child input');
            permanentAddressFields.forEach(field => {
                field.addEventListener('blur', function() {
                    if (sameAddressCheckbox.checked) {
                        // Update correspondence address fields
                        const correspondenceField = document.querySelector(`input[name="correspondence_${this.name.split('_')[1]}"]`);
                        if (correspondenceField) {
                            correspondenceField.value = this.value;
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>