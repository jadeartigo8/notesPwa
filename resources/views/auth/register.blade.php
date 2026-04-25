<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: #f4f6f9;
            font-family: system-ui, sans-serif;
            margin: 0;
            padding: 0;
        }
        .auth-container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .auth-card {
            width: 90%;
            max-width: 400px;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,.1);
            box-sizing: border-box;
        }
        .auth-card h5 {
            font-size: 1.2rem;
            margin-bottom: 15px;
        }
        .input-wrapper {
            position: relative;
        }
        .input-wrapper .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #8a8d91;
            font-size: 0.95rem;
            pointer-events: none;
        }
        .input-wrapper:focus-within .input-icon {
            color: #0d6efd;
        }
        .auth-card input.form-control {
            padding: 10px 10px 10px 36px;
            font-size: 1rem;
        }
        .divider {
            border: none;
            border-top: 1px solid #dadde1;
            margin: 20px 0;
        }
        .login-text {
            text-align: center;
            color: #606770;
            font-size: 0.95rem;
        }
        .login-text a {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 600;
        }
        .login-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="auth-container">
    <form action="{{ route('register.store') }}" method="POST" class="auth-card">
        @csrf
        <h5 class="text-center mb-3">
            <i class="fa-solid fa-user-plus me-2"></i>Create Account
        </h5>

        <div class="mb-2">
            <div class="input-wrapper">
                <i class="fa-solid fa-user input-icon"></i>
                <input type="text" name="name" class="form-control" placeholder="Full Name" value="{{ old('name') }}">
            </div>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-2">
            <div class="input-wrapper">
                <i class="fa-solid fa-envelope input-icon"></i>
                <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}">
            </div>
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <div class="input-wrapper">
                <i class="fa-solid fa-lock input-icon"></i>
                <input type="password" name="password" class="form-control" placeholder="Password">
            </div>
            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="fa-solid fa-right-to-bracket me-2"></i>Register
        </button>

        <hr class="divider">
        <p class="login-text">Already have an account? <a href="{{ route('login') }}">Log In</a></p>
    </form>
</div>

</body>
</html>