<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bs-body-font-family: 'Inter', sans-serif;
        }

        body {
            font-family: var(--bs-body-font-family);
            background-color: var(--bs-tertiary-bg);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            border: none;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            max-width: 900px;
            width: 100%;
        }

        .login-sidebar {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .nav-pills .nav-link {
            color: var(--bs-body-color);
            border-radius: 0.5rem;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
        }

        .nav-pills .nav-link.active {
            background-color: var(--bs-primary);
            color: white;
            box-shadow: 0 0.25rem 0.5rem rgba(13, 110, 253, 0.3);
        }

        .theme-switch {
            position: absolute;
            top: 1rem;
            right: 1rem;
        }
    </style>
</head>
<body>

    <!-- Theme Switcher -->
    <button class="btn btn-outline-secondary rounded-circle theme-switch shadow-sm bg-body" id="theme-toggle" type="button">
        <i class="bi bi-moon fs-5" id="theme-icon"></i>
    </button>

    <div class="container py-5">
        <div class="card login-card mx-auto">
            <div class="row g-0">
                <!-- Image / Branding Column -->
                <div class="col-md-5 d-none d-md-flex login-sidebar">
                    <div class="mb-4">
                        <div class="bg-white text-primary rounded d-inline-flex align-items-center justify-content-center p-3 mb-3">
                            <i class="bi bi-cart3 fs-1"></i>
                        </div>
                        <h2 class="fw-bold mb-2">EcomVendor</h2>
                        <p class="text-white-50 lead">The multi-vendor ecosystem engine.</p>
                    </div>
                </div>

                <!-- Form Column -->
                <div class="col-md-7">
                    <div class="card-body p-4 p-lg-5 h-100 d-flex flex-column justify-content-center">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold mb-1">Welcome Back</h3>
                            <p class="text-muted">Select your portal to continue</p>
                        </div>

                        <!-- Multi-Guard Tabs -->
                        <ul class="nav nav-pills justify-content-center gap-2 mb-4" id="loginTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-medium" id="buyer-tab" data-bs-toggle="pill" data-bs-target="#buyer-panel" type="button" role="tab">Buyer</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-medium" id="seller-tab" data-bs-toggle="pill" data-bs-target="#seller-panel" type="button" role="tab">Seller</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-medium" id="admin-tab" data-bs-toggle="pill" data-bs-target="#admin-panel" type="button" role="tab">Admin</button>
                            </li>
                        </ul>

                        <!-- Tab Content -->
                        <div class="tab-content" id="loginTabsContent">
                            
                            <!-- Generic Form Template macro -->
                            @php
                                $formTemplate = function($type) {
                                    $action = route('admin.login.submit');
                                    $color = $type == 'Admin' ? 'danger' : ($type == 'Seller' ? 'success' : 'primary');
                                    return '
                                        <form action="'.$action.'" method="POST">
                                            '.csrf_field().'
                                            <input type="hidden" name="user_type" value="'.strtolower($type).'">
                                            <div class="form-floating mb-3">
                                                <input type="email" name="email" class="form-control" id="'.$type.'Email" placeholder="name@example.com" required>
                                                <label for="'.$type.'Email">Email address</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input type="password" name="password" class="form-control" id="'.$type.'Password" placeholder="Password" required>
                                                <label for="'.$type.'Password">Password</label>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mb-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" name="remember" type="checkbox" value="1" id="'.$type.'Remember">
                                                    <label class="form-check-label text-muted small" for="'.$type.'Remember">
                                                        Remember me
                                                    </label>
                                                </div>
                                                <a href="#" class="text-decoration-none small text-'.$color.'">Forgot password?</a>
                                            </div>
                                            <button type="submit" class="btn btn-'.$color.' w-100 py-3 fw-bold rounded-3">Login as '.$type.'</button>
                                            
                                            <!-- Error display -->
                                            '.(session("error_{strtolower($type)}") ? '<div class="alert alert-danger mt-3 py-2 small">'.session("error_{strtolower($type)}").'</div>' : '').'
                                        </form>
                                    ';
                                };
                            @endphp

                            <!-- Buyer Panel -->
                            <div class="tab-pane fade show active" id="buyer-panel" role="tabpanel" aria-labelledby="buyer-tab">
                                {!! $formTemplate('Buyer') !!}
                                <div class="text-center mt-4 pt-2 border-top">
                                    <p class="small text-muted mb-0">Don\'t have an account? <a href="#" class="text-decoration-none fw-semibold">Sign up</a></p>
                                </div>
                            </div>

                            <!-- Seller Panel -->
                            <div class="tab-pane fade" id="seller-panel" role="tabpanel" aria-labelledby="seller-tab">
                                {!! $formTemplate('Seller') !!}
                                <div class="text-center mt-4 pt-2 border-top">
                                    <p class="small text-muted mb-0">Want to sell with us? <a href="{{ route('seller.register') }}" class="text-decoration-none fw-semibold text-success">Register Store</a></p>
                                </div>
                            </div>

                            <!-- Admin Panel -->
                            <div class="tab-pane fade" id="admin-panel" role="tabpanel" aria-labelledby="admin-tab">
                                {!! $formTemplate('Admin') !!}
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Theme Toggle
        document.addEventListener('DOMContentLoaded', () => {
            const themeToggleBtn = document.getElementById('theme-toggle');
            const themeIcon = document.getElementById('theme-icon');
            
            const setTheme = (theme) => {
                document.documentElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem('theme', theme);
                if (theme === 'dark') {
                    themeIcon.classList.remove('bi-moon');
                    themeIcon.classList.add('bi-sun');
                } else {
                    themeIcon.classList.remove('bi-sun');
                    themeIcon.classList.add('bi-moon');
                }
            };

            const savedTheme = localStorage.getItem('theme') || 'light';
            setTheme(savedTheme);

            themeToggleBtn.addEventListener('click', () => {
                const currentTheme = document.documentElement.getAttribute('data-bs-theme');
                setTheme(currentTheme === 'dark' ? 'light' : 'dark');
            });

            // Hash-based tab switching
            const hash = window.location.hash;
            if (hash) {
                const tabEl = document.querySelector(`button[data-bs-target="${hash}-panel"]`);
                if (tabEl) {
                    const tab = new bootstrap.Tab(tabEl);
                    tab.show();
                }
            }
        });
    </script>
</body>
</html>
