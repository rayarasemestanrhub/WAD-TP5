<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - TeluCar</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
        font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        background: linear-gradient(rgba(15, 23, 42, 0.45), rgba(15, 23, 42, 0.45)), 
        url("{{ asset('images/telkom_university_cover.jpg') }}") no-repeat center center fixed;
        background-size: cover;
        color: #1d1d1f;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        -webkit-font-smoothing: antialiased;
}
        .auth-card {
         width: 100%;
        max-width: 400px;
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        padding: 40px 36px;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.4);
}
        .brand-header {
            text-align: center;
            margin-bottom: 28px;
        }
        .brand-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            background-color: #1d1d1f;
            color: #ffffff;
            border-radius: 12px;
            font-weight: 700;
            font-size: 18px;
            letter-spacing: -0.5px;
            margin-bottom: 14px;
        }
        .brand-header h1 {
            font-size: 24px;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: #1d1d1f;
            margin-bottom: 6px;
        }
        .brand-header p {
            font-size: 14px;
            color: #86868b;
        }
        .status-msg {
            background-color: #e8f5e9;
            color: #1b5e20;
            font-size: 13px;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
            text-align: center;
        }
        .error-box {
            background-color: #fff2f2;
            color: #d93025;
            font-size: 13px;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
        }
        .error-box ul {
            list-style: none;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #424245;
            margin-bottom: 6px;
        }
        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 12px 14px;
            font-size: 15px;
            color: #1d1d1f;
            background-color: #ffffff;
            border: 1px solid #d2d2d7;
            border-radius: 12px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="text"]:focus {
            border-color: #0071e3;
            box-shadow: 0 0 0 3px rgba(0, 113, 227, 0.15);
        }
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 16px 0 24px;
            font-size: 13px;
        }
        .show-password-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #6e6e73;
            cursor: pointer;
            margin-bottom: 0;
            user-select: none;
        }
        .show-password-label input {
            width: 15px;
            height: 15px;
            accent-color: #0071e3;
            cursor: pointer;
        }
        .link-subtle {
            color: #0066cc;
            text-decoration: none;
        }
        .link-subtle:hover {
            text-decoration: underline;
        }
        .btn-submit {
            width: 100%;
            padding: 13px;
            background-color: #0071e3;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
        }
        .btn-submit:hover {
            background-color: #0077ed;
        }
        .btn-submit:active {
            transform: scale(0.99);
        }
        .auth-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #f0f0f2;
            font-size: 13px;
            color: #6e6e73;
        }
    </style>
</head>
<body>

    <div class="auth-card">
        <div class="brand-header">
            <div style="text-align: center; margin-bottom: 16px;">
    <img src="{{ asset('images/TELU_CAR_LOGO_BK.png') }}" alt="TeluCar Logo" style="height: 56px; width: auto; object-fit: contain;">
</div>
            <h1>Sign in to TeluCar</h1>
            <p>Enter your credentials to access your account</p>
        </div>

        @if (session('status'))
            <div class="status-msg">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="kanaya8888@example.com" required autofocus autocomplete="username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
            </div>

            <div class="form-options">
                <label class="show-password-label" for="show_password">
                    <input id="show_password" type="checkbox" onclick="togglePassword()">
                    <span>Show password</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="link-subtle" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
            </div>

            <button type="submit" class="btn-submit">Sign In</button>
        </form>

        <div class="auth-footer">
            Don't have an account? <a href="{{ route('register') }}" class="link-subtle">Create one now</a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>
</html>