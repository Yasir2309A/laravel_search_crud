<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light">

<!-- Top Navbar with Login button -->
<nav class="navbar navbar-light bg-info mb-4">
    <div class="container justify-content-between">
        <a class="navbar-brand text-white fw-bold" href="#">MyApp</a>
        <a href="/" class="btn btn-light">Login</a>
    </div>
</nav>

<!-- Registration Form Card -->
<div class="container" style="max-width: 600px;">
    <div class="card">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0"><i class="fas fa-user-plus"></i> User Registration</h4>
        </div>
        <div class="card-body">

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Registration Form -->
            <form action="{{ url('form') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="name" placeholder="Enter your full name" >
                    <span class="text-danger">@error('name'){{ $message }}@enderror</span>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" name="email" placeholder="Enter email" >
                    <span class="text-danger">@error('email'){{ $message }}@enderror</span>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="number" class="form-control" name="phone" placeholder="Enter phone number">
                    <span class="text-danger">@error('phone'){{ $message }}@enderror</span>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Enter password" >
                    <span class="text-danger">@error('password'){{ $message }}@enderror</span>
                </div>

                <div class="mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    <select class="form-select" name="gender" >
                        <option value="">-- Select Gender --</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                    <span class="text-danger">@error('gender'){{ $message }}@enderror</span>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>

                <div class="mt-3 text-center">
                    <a href="{{ url('/') }}" class="btn btn-link">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS (for alert close) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
