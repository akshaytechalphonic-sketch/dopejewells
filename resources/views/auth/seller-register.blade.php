<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Seller Registration - {{ config('app.name', 'Laravel') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --bs-body-font-family: 'Inter', sans-serif; }
        body { font-family: var(--bs-body-font-family); background-color: var(--bs-tertiary-bg); display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 2rem 0; }
        .register-card { border: none; border-radius: 1rem; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15); max-width: 500px; width: 100%; }
        .register-header { background: linear-gradient(135deg, #198754 0%, #157347 100%); color: white; padding: 2rem; border-radius: 1rem 1rem 0 0; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card register-card mx-auto">
            <div class="register-header">
                <i class="bi bi-shop fs-1 mb-3"></i>
                <h3 class="fw-bold mb-0">Seller Registration</h3>
                <p class="text-white-50 mb-0">Join our marketplace today</p>
            </div>
            <div class="card-body p-4 p-lg-5">
                <form action="{{ route('seller.register.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Shop Name</label>
                        <input type="text" name="shop_name" class="form-control" required value="{{ old('shop_name') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-3 fw-bold rounded-3">Register Store</button>
                </form>
                <div class="text-center mt-4 pt-2 border-top">
                    <p class="small text-muted mb-0">Already have an account? <a href="{{ route('admin.login') }}" class="text-decoration-none fw-semibold text-success">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
