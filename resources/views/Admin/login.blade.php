<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <!-- Bootstrap CDN for styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light">

<!-- Top Navbar with Signup link -->
<nav class="navbar navbar-light bg-info mb-4">
    <div class="container justify-content-between">
        <a class="navbar-brand text-white fw-bold" href="#">MyApp</a>
        <a href="{{ url('form') }}" class="btn btn-light">Signup</a>
    </div>
</nav>

<!-- Login Form Container -->
<div class="container" style="max-width: 500px;">
    <div class="card">
        <div class="card-header text-center bg-info text-white">
            <h4><i class="fas fa-sign-in-alt"></i> User Login</h4>
        </div>
        <div class="card-body">

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <!-- Error Message -->
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <!-- Login Form -->
            <form action="{{ url('login')}}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Email address</label>
                    <input type="email" class="form-control" name="email" placeholder="Enter email" required>
                    <span class="text-danger">@error('email'){{ $message }}@enderror</span>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Enter Password" required>
                    <span class="text-danger">@error('password'){{ $message }}@enderror</span>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-info">Login</button>
                </div>

                <div class="mt-3 text-center">
                    <a href="{{ url('form') }}">Don't have an account? Register here</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
