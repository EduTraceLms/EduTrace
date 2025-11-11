@php
    // Redirect to login if not logged in
    if (!session('user_name')) {
        header('Location: ' . route('login'));
        exit;
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edutrace | School Data Management</title>
    <!-- <link rel="icon" type="image/png" href="{{ asset('logo_2.png') }}"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
    
        :root {
            --primary:rgb(25, 26, 29);
            --secondary: #6c757d;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
            --light: #f8f9fc;
            --dark: #5a5c69;
            --background: #f8f9fc;
            --sidebar-bg:rgb(70, 62, 58);
            --sidebar-color: #fff;
            --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            --transition: all 0.15s ease;
        }
        
        body {
            background: linear-gradient(135deg, #f8f9fc 0%, #e9ecef 100%);
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color:rgb(0, 0, 0);
            min-height: 100vh;
        }
        
        /* Sidebar */
        #sidebar {
            background: linear-gradient(180deg, var(--sidebar-bg) 10%, #224abe 100%);
            color: var(--sidebar-color);
            width: 220px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.2);
            z-index: 100;
            transition: var(--transition);
        }
        
        .sidebar-brand {
            height: 70px;
            padding: 1.5rem 1rem;
            font-size: 1.2rem;
            font-weight: 800;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.05rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .sidebar-nav {
            padding: 0;
            list-style: none;
        }
        
        .sidebar-item {
            position: relative;
            margin: 0.5rem 0;
        }
        
        .sidebar-link {
            display: block;
            padding: 0.75rem 1rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .sidebar-link:hover, .sidebar-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-link i {
            margin-right: 0.75rem;
        }
        
        /* Main Content */
        #content {
            margin-left: 210px;
            padding: 20px;
            transition: var(--transition);
        }
        
        /* Topbar */
        #topbar {
            background-color: #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            height: 70px;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            border-radius: 10px;
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: var(--card-shadow);
            margin-bottom: 24px;
            transition: var(--transition);
            background-color: #fff;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 2rem 0 rgba(58, 59, 69, 0.2);
        }
        
        .card-header {
            background: linear-gradient(90deg, var(--primary) 0%, #2a5bd9 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            font-weight: 700;
            border-bottom: none;
            padding: 1rem 1.5rem;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        /* Buttons */
        .btn-primary {
            background: linear-gradient(90deg, var(--primary) 0%, #2a5bd9 100%);
            border: none;
            border-radius: 8px;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }
        
        .btn-primary:hover {
            background: linear-gradient(90deg, #2a5bd9 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.15);
        }
        
        .btn-light {
            background-color: white;
            color: var(--primary);
            border: 1px solid #e3e6f0;
            border-radius: 8px;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
        }
        
        .btn-light:hover {
            background-color: #f8f9fc;
            color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }
        
        .btn-action {
            padding: 0.35rem 0.65rem;
            font-size: 0.875rem;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.06);
        }
        
        /* Status Badges */
        .status-badge {
            padding: 0.35em 0.65em;
            font-size: 0.75em;
            font-weight: 600;
            border-radius: 0.375rem;
            letter-spacing: 0.5px;
        }
        
        .badge-active {
            background-color: rgba(28, 200, 138, 0.15);
            color: var(--success);
        }
        
        .badge-inactive {
            background-color: rgba(108, 117, 125, 0.15);
            color: var(--secondary);
        }
        
        /* Table Styling */
        #schoolsTable {
            font-size: 0.9rem;
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }
        
        #schoolsTable th {
            font-weight: 700;
            color: var(--dark);
            background-color: #f8f9fc;
            padding: 0.75rem 1rem;
            border-top: 1px solid #e3e6f0;
        }
        
        #schoolsTable td {
            padding: 1rem;
            vertical-align: middle;
            border-top: 1px solid #e3e6f0;
        }
        
        #schoolsTable tr:last-child td {
            border-bottom: 1px solid #e3e6f0;
        }
        
        #schoolsTable tbody tr {
            transition: var(--transition);
        }
        
        #schoolsTable tbody tr:hover {
            background-color: #f8f9fc;
            transform: scale(1.01);
        }
        
        /* Action Buttons */
        .action-buttons {
            white-space: nowrap;
        }
        
        /* Modal Styling */
        .modal-content {
            border-radius: 12px;
            box-shadow: 0 0.5rem 2rem rgba(0, 0, 0, 0.2);
            border: none;
        }
        
        .modal-header {
            background: linear-gradient(90deg, var(--primary) 0%, #2a5bd9 100%);
            color: white;
            border-radius: 12px 12px 0 0;
            padding: 1.25rem 1.5rem;
        }
        
        .modal-title {
            font-weight: 700;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .modal-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid #e3e6f0;
        }
        
        /* Form Styling */
        .form-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d3e2;
            transition: var(--transition);
            font-size: 0.9375rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        .required-field::after {
            content: "*";
            color: var(--danger);
            margin-left: 4px;
        }
        
        /* Toast Container */
        #toastContainer {
            z-index: 1100;
        }
        
        .toast {
            border-radius: 8px;
            box-shadow: var(--card-shadow);
            border: none;
        }
        
        /* API Status Indicator */
        .api-status {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
        }
        
        /* Loading Animation */
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        
        .loading-row td {
            animation: pulse 1.5s infinite;
            text-align: center;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 768px) {
            #sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
                margin-bottom: 20px;
            }
            
            #content {
                margin-left: 0;
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .card-header .btn {
                margin-top: 0.75rem;
                align-self: flex-end;
            }
            
            .table-responsive {
                border-radius: 8px;
                border: 1px solid #e3e6f0;
            }
        }
        
        /* Custom Utilities */
        .text-gradient {
            background: linear-gradient(90deg, var(--primary) 0%, #2a5bd9 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .icon-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(78, 115, 223, 0.1);
            color: var(--primary);
            margin-right: 12px;
        }
        
        /* Stats Cards */
        .stat-card {
            border-left: 4px solid;
            border-radius: 8px;
        }
        
        .stat-card-primary {
            border-left-color: var(--primary);
        }
        
        .stat-card-success {
            border-left-color: var(--success);
        }
        
        .stat-card-info {
            border-left-color: var(--info);
        }
        
        .stat-card-warning {
            border-left-color: var(--warning);
        }
        
        /* Search Box */
        .search-box {
            position: relative;
        }
        
        .search-box input {
            padding-left: 40px;
            border-radius: 20px;
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 12px;
            color: #b7b9cc;
        }
        
        /* User Profile in Topbar */
        .user-profile {
            display: flex;
            align-items: center;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 10px;
        }
    
</style>
</head>
<body>
    <!-- Sidebar -->
@include('partials.sidebar')

    <!-- Main Content -->
    <div id="content">
        <!-- Topbar -->
        <div id="topbar">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" class="form-control" placeholder="Search..." style="width: 300px;">
            </div>
            @php
                $userName = session('user_name', 'Guest');
                $userInitials = collect(explode(' ', $userName))->map(fn($n) => mb_substr($n,0,2))->implode('');
            @endphp
            <div class="user-profile">
                <div class="user-avatar" style="text-transform:uppercase;">{{ $userInitials }}</div>
                <div>
                    <div class="fw-bold" style="text-transform:capitalize;">{{ $userName }}</div>
                    <div class="small text-muted">
                        @if(session('user_name'))
                            User
                        @else
                            Not logged in
                        @endif
                    </div>
                </div>
                @if(session('user_name'))
                    <form action="{{ route('logout') }}" method="POST" style="margin-left: 15px;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-light" style="margin-left:10px;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-primary h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Schools</div>
                                <div class="h5 mb-0 fw-bold text-gray-800" id="schools_total"></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-school fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-success h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="text-xs fw-bold text-success text-uppercase mb-1">Active Schools</div>
                                <div class="h5 mb-0 fw-bold text-gray-800" id="active_schools_count"></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-warning h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="text-xs fw-bold text-danger text-uppercase mb-1">InActive Schools</div>
                                <div class="h5 mb-0 fw-bold text-gray-800" id="Inactive_schools_count"></div>
                            </div>
                            <div class="col-auto">
                                <i class="bi bi-x-circle-fill fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card stat-card-info h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="text-xs fw-bold text-info text-uppercase mb-1">Total Students</div>
                                <div class="h5 mb-0 fw-bold text-gray-800" id="total_students_count"></div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-graduate fa-2x text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1"><i class="fas fa-school text-gradient me-2"></i>Schools</h4>
                        <p class="text-muted mb-0">Manage all schools in your Edutrace</p>
                    </div>
                    <div class="d-flex">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#schoolModal">
                            <i class="fas fa-plus me-1"></i> Add New School
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Registered Schools</h5>
                        <span class="badge bg-primary" id="schools_length"></span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="schoolsTable" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>School Name</th>
                                        <th>Address</th>
                                        <th>Phone</th>
                                        <th>Principal</th>
                                        <th style="text-wrap: nowrap;">Total Students</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="loading-row">
                                        <td colspan="7" class="text-center py-4">
                                            <div class="d-flex align-items-center justify-content-center">
                                                <div class="spinner-border text-primary me-2" role="status">
                                                    <span class="visually-hidden">Loading...</span>
                                                </div>
                                                Loading schools data...
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- School Modal -->
    <div class="modal fade" id="schoolModal" tabindex="-1" aria-labelledby="schoolModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="schoolModalLabel">Add New School</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="schoolForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="school_name" class="form-label required-field">School Name</label>
                                <input type="text" class="form-control" id="school_name" name="school_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="principal_name" class="form-label required-field">Principal Name</label>
                                <input type="text" class="form-control" id="principal_name" name="principal_name" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label required-field">Address</label>
                            <input type="text" class="form-control" id="address" name="address" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="city" class="form-label required-field">City</label>
                                <input type="text" class="form-control" id="city" name="city" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="state" class="form-label required-field">State</label>
                                <input type="text" class="form-control" id="state" name="state" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="pincode" class="form-label required-field">Pincode</label>
                                <input type="text" class="form-control" id="pincode" name="pincode" required maxlength="6">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone_number" class="form-label required-field">Phone Number</label>
                                <input type="text" class="form-control" id="phone_number" name="phone_number" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="alt_phone_number" class="form-label required-field">Alt Phone Number</label>
                                <input type="text" class="form-control" id="alt_phone_number" name="alt_phone_number" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label required-field">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="website_url" class="form-label">Website URL</label>
                                <input type="url" class="form-control" id="website_url" name="website_url">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="school_type" class="form-label">School Type</label>
                                <select class="form-select" id="school_type" name="school_type">
                                    <option value="">Select Type</option>
                                    <option value="Public">Public</option>
                                    <option value="Private">Private</option>
                                    <option value="International">International</option>
                                    <option value="Government">Government</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="established_year" class="form-label">Established Year</label>
                                <input type="number" class="form-control" id="established_year" name="established_year" min="1900" max="2099">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="total_students" class="form-label">Total Students</label>
                                <input type="number" class="form-control" id="total_students" name="total_students" min="0">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="total_teachers" class="form-label">Total Teachers</label>
                                <input type="number" class="form-control" id="total_teachers" name="total_teachers" min="0">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveSchoolBtn">Save School</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit School Modal -->
    <div class="modal fade" id="editSchoolModal" tabindex="-1" aria-labelledby="editSchoolModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editSchoolModalLabel">Edit School</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editSchoolForm">
                        <input type="hidden" id="edit_school_id" name="school_id">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_school_name" class="form-label required-field">School Name</label>
                                <input type="text" class="form-control" id="edit_school_name" name="school_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_principal_name" class="form-label required-field">Principal Name</label>
                                <input type="text" class="form-control" id="edit_principal_name" name="principal_name" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="edit_address" class="form-label required-field">Address</label>
                            <input type="text" class="form-control" id="edit_address" name="address" required>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="edit_city" class="form-label required-field">City</label>
                                <input type="text" class="form-control" id="edit_city" name="city" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="edit_state" class="form-label required-field">State</label>
                                <input type="text" class="form-control" id="edit_state" name="state" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="edit_pincode" class="form-label required-field">Pincode</label>
                                <input type="text" class="form-control" id="edit_pincode" name="pincode" required maxlength="6">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_phone_number" class="form-label required-field">Phone Number</label>
                                <input type="text" class="form-control" id="edit_phone_number" name="phone_number" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_email" class="form-label required-field">Email</label>
                                <input type="email" class="form-control" id="edit_email" name="email" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_website_url" class="form-label">Website URL</label>
                                <input type="url" class="form-control" id="edit_website_url" name="website_url">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_school_type" class="form-label">School Type</label>
                                <select class="form-select" id="edit_school_type" name="school_type">
                                    <option value="">Select Type</option>
                                    <option value="Public">Public</option>
                                    <option value="Private">Private</option>
                                    <option value="International">International</option>
                                    <option value="Government">Government</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="edit_established_year" class="form-label">Established Year</label>
                                <input type="number" class="form-control" id="edit_established_year" name="established_year" min="1900" max="2099">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="edit_total_students" class="form-label">Total Students</label>
                                <input type="number" class="form-control" id="edit_total_students" name="total_students" min="0">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="edit_status" class="form-label">Status</label>
                                <select class="form-select" id="edit_status" name="status">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="updateSchoolBtn">Update School</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3"></div>

    <!-- API Status Indicator -->

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // API Base URL - Update this to match your Laravel application URL
        const API_BASE_URL = 'http://127.0.0.1:8000/api';

        document.addEventListener('DOMContentLoaded', function() {
            // Load schools when page loads
            loadSchools();

            // Save school button event listener
            document.getElementById('saveSchoolBtn').addEventListener('click', function() {
                addSchool();
            });

            // Update school button event listener
            document.getElementById('updateSchoolBtn').addEventListener('click', function() {
                updateSchool();
            });

            // Initialize API status toast
            const apiStatusToast = new bootstrap.Toast(document.querySelector('.api-status .toast'));
            apiStatusToast.show();
        });

        // Function to show toast messages
        function showToast(message, type = 'success') {
            const toastContainer = document.getElementById('toastContainer');
            const toastEl = document.createElement('div');
            toastEl.className = `toast align-items-center text-white bg-${type} border-0 mb-2`;
            toastEl.role = 'alert';
            toastEl.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto"
                            data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            `;
            toastContainer.appendChild(toastEl);
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
            
            // Remove toast after it's hidden
            toastEl.addEventListener('hidden.bs.toast', function() {
                toastEl.remove();
            });
        }

        // Function to load schools from API
        function loadSchools() {
                fetch(`${API_BASE_URL}/schools`)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (data.status) {
                    displaySchools(data.data);
                } else {
                    showToast('Error loading schools: ' + data.message, 'danger');
                }
            })
            .catch(error => {
                showToast('Error: ' + error.message, 'danger');
                console.error('Error:', error);
            });
        }

        // Function to display schools in the table
        function displaySchools(schools) {
            console.log(schools);
            
            document.getElementById("schools_length").textContent = schools.length +' Schools';

            document.getElementById("schools_total").textContent = schools.length;
            let activeCount = schools.filter(school => school.status === 1).length;
            document.getElementById("active_schools_count").textContent = activeCount;

            let InactiveCount = schools.filter(school => school.status === 0).length;
            document.getElementById("Inactive_schools_count").textContent = InactiveCount;

            let totalStudents = schools.reduce((sum, school) => sum + (school.total_students || 0), 0);
            document.getElementById("total_students_count").textContent = totalStudents;


            const tbody = document.querySelector('#schoolsTable tbody');
            tbody.innerHTML = '';

            if (schools.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4">No schools found</td></tr>';
                return;
            }

            schools.forEach((school, index)=> {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="icon-circle">
                                <i class="fas fa-school"></i>
                            </div>
                            <div>
                                <div class="fw-bold">${school.school_name}</div>
                                <div class="text-muted small">ID: ${school.school_id}</div>
                            </div>
                        </div>
                    </td>
                    <td>${school.address}, ${school.city}, ${school.state}-${school.pincode}</td>
                    <td>${school.phone_number}</td>
                    <td>${school.principal_name}</td>
                    <td>${school.total_students}</td>
                    <td><span class="status-badge ${school.status ? 'badge-active' : 'badge-inactive'}">${school.status ? 'Active' : 'Inactive'}</span></td>
                    <td class="action-buttons">
                        <button class="btn btn-sm btn-outline-primary btn-action me-1" onclick="editSchool(${school.school_id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger btn-action" onclick="deleteSchool(${school.school_id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Function to add a new school
        function addSchool() {
    const form = document.getElementById("schoolForm");
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    axios.post(`${API_BASE_URL}/schools`, data)
        .then(response => {
            showToast(response.data.message, "success");
            const modal = bootstrap.Modal.getInstance(document.getElementById("schoolModal"));
            modal.hide();
            form.reset();
            loadSchools();
        })
        .catch(error => {
            if (error.response && error.response.data.errors) {
                console.error("Validation Errors:", error.response.data.errors);
                showToast("Validation failed. Please fix inputs.", "danger");
            } else {
                showToast("Server error. Try again!", "danger");
            }
        });
}


        // Function to edit a school
        function editSchool(id) {
        // Fetch existing school data
        fetch(`${API_BASE_URL}/schools/${id}`)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (data.status) {
                    const school = data.data;
                    
                    // Fill form fields
                    document.getElementById('edit_school_id').value = school.school_id;
                    document.getElementById('edit_school_name').value = school.school_name;
                    document.getElementById('edit_principal_name').value = school.principal_name;
                    document.getElementById('edit_address').value = school.address;
                    document.getElementById('edit_city').value = school.city;
                    document.getElementById('edit_state').value = school.state;
                    document.getElementById('edit_pincode').value = school.pincode;
                    document.getElementById('edit_phone_number').value = school.phone_number;
                    document.getElementById('edit_email').value = school.email;
                    document.getElementById('edit_website_url').value = school.website_url || '';
                    document.getElementById('edit_school_type').value = school.school_type || '';
                    document.getElementById('edit_established_year').value = school.established_year || '';
                    document.getElementById('edit_total_students').value = school.total_students || '';
                    document.getElementById('edit_status').value = school.status ? '1' : '0';

                    // Show modal
                    const editModal = new bootstrap.Modal(document.getElementById('editSchoolModal'));
                    editModal.show();
                } else {
                    showToast('Error loading school data: ' + data.message, 'danger');
                }
            })
            .catch(error => {
                showToast('Error: ' + error.message, 'danger');
                console.error('Error:', error);
            });
    }

        // Function to update a school
        function updateSchool() {
    const schoolId = document.getElementById('edit_school_id').value;
    const form = document.getElementById('editSchoolForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    Swal.fire({
        title: "Are you sure?",
        text: "Do you want to update this school?",
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, update it!"
    }).then((result) => {
        if (result.isConfirmed) {
            axios.put(`${API_BASE_URL}/schools/${schoolId}`, data)
                .then(response => {
                    Swal.fire(
                        "Updated!",
                        response.data.message,
                        "success"
                    );
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editSchoolModal'));
                    modal.hide();
                    form.reset();
                    loadSchools();
                })
                .catch(error => {
                    if (error.response && error.response.data.errors) {
                        console.error("Validation Errors:", error.response.data.errors);
                        Swal.fire(
                            "Validation Error",
                            "Please fix the inputs and try again.",
                            "warning"
                        );
                    } else {
                        Swal.fire(
                            "Error!",
                            "Failed to update school.",
                            "error"
                        );
                    }
                });
        }
    });
}


        // Function to delete a school
        function deleteSchool(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            axios.delete(`${API_BASE_URL}/schools/${id}`)
                .then(response => {
                    Swal.fire(
                        "Deleted!",
                        response.data.message,
                        "success"
                    );
                    loadSchools();
                })
                .catch(error => {
                    console.error(error);
                    Swal.fire(
                        "Error!",
                        "Failed to delete school.",
                        "error"
                    );
                });
        }
    });
}



    </script>
</body>
</html>