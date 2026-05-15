<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Seller Login - {{ config('app.name', 'Laravel') }}</title>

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
            max-width: 450px;
            width: 100%;
        }

        .login-header {
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="card login-card mx-auto">
            <div class="login-header">
                <i class="bi bi-shop fs-1 mb-2"></i>
                <h3 class="fw-bold mb-0">Seller Portal</h3>
                <p class="text-white-50 small mb-0">Manage your store & products</p>
            </div>
            <div class="card-body p-4 p-lg-5">
                <form action="{{ route('seller.login.submit') }}" method="POST">
                    @csrf
                    <input type="hidden" name="user_type" value="seller">
                    
                    <div class="form-floating mb-3">
                        <input type="email" name="email" class="form-control" id="sellerEmail" placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
                        <label for="sellerEmail">Email address</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="password" name="password" class="form-control" id="sellerPassword" placeholder="Password" required>
                        <label for="sellerPassword">Password</label>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" name="remember" type="checkbox" value="1" id="sellerRemember">
                            <label class="form-check-label text-muted small" for="sellerRemember">
                                Remember me
                            </label>
                        </div>
                        <a href="#" class="text-decoration-none small text-success">Forgot?</a>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-3 fw-bold rounded-3">Login as Seller</button>

                    @if (session('error_seller'))
                        <div class="alert alert-danger mt-3 py-2 small">
                            {{ session('error_seller') }}
                        </div>
                    @endif

                    <div class="text-center mt-4 pt-2 border-top">
                        <p class="small text-muted mb-0">Want to sell with us? <a href="{{ route('seller.register') }}" class="text-decoration-none fw-semibold text-success">Register Store</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
