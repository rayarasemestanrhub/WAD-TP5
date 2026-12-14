<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - TeluCar</title>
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
            margin-bottom: 26px;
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
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #424245;
            margin-bottom: 6px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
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
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #0071e3;
            box-shadow: 0 0 0 3px rgba(0, 113, 227, 0.15);
        }
        .btn-submit {
            width: 100%;
            padding: 13px;
            margin-top: 8px;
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
        .link-subtle {
            color: #0066cc;
            text-decoration: none;
        }
        .link-subtle:hover {
            text-decoration: underline;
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
            <h1>Create your account</h1>
            <p>Join TeluCar to manage and book vehicles</p>
        </div>

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Baim Ibrahim" required autofocus autocomplete="name">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="baim77@gmail.com" required autocomplete="username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="••••••••" required autocomplete="new-password">
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="••••••••" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn-submit">Continue</button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="{{ route('login') }}" class="link-subtle">Sign in</a>
        </div>
    </div>

</body>
</html>