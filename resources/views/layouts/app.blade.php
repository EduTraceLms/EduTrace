<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edutrace | School Data Management</title>
    <!-- <link rel="icon" type="image/png" href="{{ asset('logo_2.png') }}"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
    
        :root {
            --primary: #4e73df;
            --secondary: #6c757d;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
            --light: #f8f9fc;
            --dark: #5a5c69;
            --background: #f8f9fc;
            --sidebar-bg: #4e73df;
            --sidebar-color: #fff;
            --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            --transition: all 0.15s ease;
        }
        
        body {
            background: linear-gradient(135deg, #f8f9fc 0%, #e9ecef 100%);
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: #5a5c69;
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
        
        /* Breadcrumb */
        .breadcrumb-bar {
            background-color: #fff;
            border-radius: 10px;
            padding: 10px 14px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,0.08);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6b7280;
            font-size: 0.95rem;
        }
        .breadcrumb-bar .bc-sep { opacity: .6; }
        .breadcrumb-bar .bc-item { color: #6b7280; text-decoration: none; }
        .breadcrumb-bar .bc-item:hover { color: var(--primary); }
        .breadcrumb-bar .bc-current { color: #111827; font-weight: 600; }
        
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
                <span class="fw-bold" style="font-size: 1.2rem;">
                    {{ session('school_name', 'School Name') }}
                </span>
            </div>
            @php
                $userName = session('user_name', 'Guest');
                $userInitials = collect(explode(' ', $userName))->map(fn($n) => mb_substr($n,0,2))->implode('');
            @endphp
            <div class="user-profile">
                <div class="user-avatar">{{ $userInitials }}</div>
                <div>
                    <div class="fw-bold">{{ $userName }}</div>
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
        
        <!-- Breadcrumb Bar -->
        <div class="breadcrumb-bar" id="breadcrumbBar"></div>
 <!-- Content Section -->
    <main class="container content-wrapper">
        @yield('content')
    </main>


    </div>

    <!-- Toast Container -->
    <div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3"></div>

    <!-- API Status Indicator -->

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Build breadcrumb from URL; allow blade override via meta data attrs
        (function() {
            function titleCase(segment) {
                return segment.replace(/[-_]+/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
            }
            function buildBreadcrumb() {
                var el = document.getElementById('breadcrumbBar');
                if (!el) return;
                var path = window.location.pathname.replace(/^\/+|\/+$/g, '');
                var parts = path ? path.split('/') : [];
                var baseUrl = window.location.origin;
                var items = [];
                // Home always first
                items.push('<a class="bc-item" href="/">Home</a>');
                var acc = '';
                for (var i = 0; i < parts.length; i++) {
                    acc += '/' + parts[i];
                    var isLast = i === parts.length - 1;
                    var label = document.body.getAttribute('data-page-title') && isLast
                        ? document.body.getAttribute('data-page-title')
                        : titleCase(decodeURIComponent(parts[i]));
                    if (!label) continue;
                    if (!isLast) {
                        items.push('<span class="bc-sep">/</span>');
                        items.push('<a class="bc-item" href="' + acc + '">' + label + '</a>');
                    } else {
                        items.push('<span class="bc-sep">/</span>');
                        items.push('<span class="bc-current">' + label + '</span>');
                    }
                }
                if (parts.length === 0) {
                    items.push('<span class="bc-sep">/</span><span class="bc-current">Dashboard</span>');
                }
                el.innerHTML = items.join('');
            }
            document.addEventListener('DOMContentLoaded', buildBreadcrumb);
        })();
    </script>
</body>
</html>