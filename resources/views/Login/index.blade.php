<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EduTrace - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts for a modern look -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;900&display=swap" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Nunito', Arial, sans-serif;
            /* Dynamic animated gradient background */
            background: linear-gradient(-45deg, #4e73df, #36b9cc, #1cc88a, #f6c23e);
            background-size: 400% 400%;
            animation: gradientBG 12s ease infinite;
        }
        @keyframes gradientBG {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            border-radius: 1.5rem;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.18);
            background: rgba(255,255,255,0.95);
            padding: 2.5rem 2rem 2rem 2rem;
            position: relative;
            overflow: hidden;
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #4e73df 60%, #36b9cc 100%);
            border-radius: 50%;
            opacity: 0.15;
            z-index: 0;
        }
        .login-logo {
            width: 60px;
            margin-bottom: 10px;
            filter: drop-shadow(0 2px 8px rgba(78,115,223,0.15));
        }
        .login-title {
            font-weight: 900;
            font-size: 2rem;
            color: #4e73df;
            margin-bottom: 0.5rem;
            letter-spacing: 1px;
        }
        .login-subtitle {
            color: #6c757d;
            font-size: 1rem;
            margin-bottom: 1.5rem;
        }
        .form-label {
            font-weight: 700;
            color: #4e73df;
        }
        .btn-primary {
            background: linear-gradient(90deg, #4e73df 60%, #36b9cc 100%);
            border: none;
            font-weight: 700;
            letter-spacing: 1px;
            transition: background 0.3s;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #36b9cc 60%, #4e73df 100%);
        }
        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78,115,223,0.15);
        }
        .alert {
            font-size: 0.95rem;
        }
        .custom-validation {
            color: #e74a3b;
            font-size: 0.97rem;
            margin-bottom: 0.5rem;
            text-align: center;
        }
        .input-group-text {
            background: #f4f7fa;
            border-right: 0;
            color: #4e73df;
            font-size: 1.2rem;
        }
        .form-control {
            border-left: 0;
        }
        @media (max-width: 576px) {
            .login-card {
                padding: 1.5rem 0.5rem 1.5rem 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card col-12 col-sm-10 col-md-6 col-lg-4">
            <div class="text-center mb-3">
                <img src="{{ asset('assets/edulogo.png') }}" alt="Edutrace Logo" class="login-logo">
                <div class="login-title">EduTrace</div>
                <div class="login-subtitle">Welcome back! Please login to your account.</div>
            </div>
            <div id="custom-validation-message" class="custom-validation d-none"></div>
            
            @if(session('error'))
                <div class="alert alert-danger text-center">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Change method to POST and action to current URL -->
            <form method="POST" action="{{ route('login.post') }}" id="loginForm" autocomplete="off" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">User Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input 
                            type="text" 
                            class="form-control @error('name') is-invalid @enderror" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}" 
                            autofocus
                            placeholder="Enter your user name"
                            autocomplete="username"
                            required
                        >
                    </div>
                    @error('name')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input 
                            type="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            id="password" 
                            name="password" 
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >
                    </div>
                    @error('password')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>

                <div class="d-grid mb-2">
                    <button type="submit" class="btn btn-primary btn-lg shadow">Login</button>
                </div>
                <!-- Forgot password link removed as per instructions -->
            </form>
        </div>
    </div>
    <!-- Bootstrap 5 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('loginForm');
            const nameInput = document.getElementById('name');
            const passwordInput = document.getElementById('password');
            const validationMsg = document.getElementById('custom-validation-message');

            form.addEventListener('submit', function(e) {
                let errors = [];
                validationMsg.classList.add('d-none');
                validationMsg.innerText = '';

                if (!nameInput.value.trim() && !passwordInput.value.trim()) {
                    errors.push('Please enter your user name and password.');
                } else if (!nameInput.value.trim()) {
                    errors.push('User name is missing. Please provide your user name.');
                } else if (!passwordInput.value.trim()) {
                    errors.push('Password is missing. Please provide your password.');
                }

                if (errors.length > 0) {
                    e.preventDefault();
                    validationMsg.innerText = errors.join(' ');
                    validationMsg.classList.remove('d-none');
                    if (!nameInput.value.trim()) {
                        nameInput.classList.add('is-invalid');
                    } else {
                        nameInput.classList.remove('is-invalid');
                    }
                    if (!passwordInput.value.trim()) {
                        passwordInput.classList.add('is-invalid');
                    } else {
                        passwordInput.classList.remove('is-invalid');
                    }
                } else {
                    nameInput.classList.remove('is-invalid');
                    passwordInput.classList.remove('is-invalid');
                }
            });

            // Remove validation message on input
            [nameInput, passwordInput].forEach(function(input) {
                input.addEventListener('input', function() {
                    validationMsg.classList.add('d-none');
                    input.classList.remove('is-invalid');
                });
            });
        });
    </script>
</body>
</html>