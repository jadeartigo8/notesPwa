<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f0f2f5;
            font-family: Helvetica, Arial, sans-serif;
        }

        .login-container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1), 0 8px 16px rgba(0, 0, 0, 0.1);
            padding: 40px 24px 48px;
            width: 80%;
            max-width: 396px;
        }

        .login-container h1 {
            color: black;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 24px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 12px;
            position: relative;
        }

        .form-group .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #8a8d91;
            font-size: 1rem;
            pointer-events: none;
        }

        .form-group input {
            width: 100%;
            border: 1px solid #dddfe2;
            border-radius: 6px;
            font-size: 1rem;
            padding: 14px 16px 14px 42px;
            color: #1c1e21;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            border-color: #1877f2;
            box-shadow: 0 0 0 2px rgba(24, 119, 242, 0.2);
        }

        .form-group:focus-within .input-icon {
            color: #1877f2;
        }

        .error-text {
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 4px;
        }

        .btn-login {
            background-color: #1877f2;
            border: none;
            border-radius: 6px;
            color: #ffffff;
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: 700;
            margin-top: 4px;
            padding: 14px;
            width: 100%;
            transition: background-color 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            background-color: #166fe5;
        }

        .divider {
            border: none;
            border-top: 1px solid #dadde1;
            margin: 20px 0;
        }

        .register-text {
            text-align: center;
            color: #606770;
            font-size: 0.95rem;
        }

        .register-text a {
            color: #1877f2;
            text-decoration: none;
            font-weight: 600;
        }

        .register-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h1>Login</h1>

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <i class="fa-solid fa-envelope input-icon"></i>
                <input type="email" name="email" placeholder="Email address" value="{{ old('email') }}">
                @error('email')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <i class="fa-solid fa-lock input-icon"></i>
                <input type="password" name="password" placeholder="Password">
                @error('password')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn-login">
                <i class="fa-solid fa-right-to-bracket"></i> Log In
            </button>
        </form>

        <hr class="divider">
        <p class="register-text">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
    </div>

</body>
</html>