<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f0f7ff;
            --card: #ffffff;
            --accent: #4a90d9;
            --accent2: #6db8f7;
            --accent-light: #e8f3fd;
            --text: #1e3a5f;
            --muted: #7a9cbf;
            --border: #d6e8f7;
            --error: #e05c5c;
            --error-bg: #fff0f0;
            --success: #2e9e6b;
            --success-bg: #edfaf4;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            background: var(--bg);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Nunito', sans-serif;
            padding: 24px 0;
            background-image:
                radial-gradient(ellipse at 15% 40%, rgba(74,144,217,0.12) 0%, transparent 55%),
                radial-gradient(ellipse at 85% 15%, rgba(109,184,247,0.1) 0%, transparent 50%);
        }
        .container { width: 100%; max-width: 430px; padding: 24px; animation: fadeUp 0.55s ease both; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 22px; padding: 36px 32px;
            box-shadow: 0 8px 40px rgba(74,144,217,0.1), 0 2px 8px rgba(0,0,0,0.04);
        }

        /* LOGO INSIDE CARD */
        .logo { text-align: center; margin-bottom: 24px; padding-bottom: 24px; border-bottom: 1px solid var(--border); }
        .logo-icon {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 18px; display: inline-flex;
            align-items: center; justify-content: center;
            font-size: 26px; margin-bottom: 10px;
            box-shadow: 0 6px 20px rgba(74,144,217,0.3);
        }
        .logo h1 { font-family: 'Playfair Display', serif; color: var(--text); font-size: 22px; }
        .logo p { color: var(--muted); font-size: 12px; margin-top: 2px; }

        .card-title { font-family: 'Playfair Display', serif; color: var(--text); font-size: 24px; margin-bottom: 4px; text-align: center; }
        .card-sub { color: var(--muted); font-size: 14px; margin-bottom: 22px; text-align: center; }
        .alert-error {
            background: var(--error-bg); border: 1px solid #f5c6c6;
            border-radius: 10px; padding: 12px 16px; margin-bottom: 18px;
        }
        .alert-error li { color: var(--error); font-size: 13px; list-style: none; padding: 2px 0; }
        .alert-success {
            background: var(--success-bg); border: 1px solid #b2e8d2;
            border-radius: 10px; padding: 12px 16px;
            color: var(--success); font-size: 13px; margin-bottom: 18px;
        }
        .field { margin-bottom: 14px; }
        label {
            display: block; font-size: 12px; font-weight: 700;
            color: var(--text); letter-spacing: 0.5px;
            text-transform: uppercase; margin-bottom: 7px;
        }
        input {
            width: 100%; padding: 12px 16px;
            background: var(--accent-light);
            border: 1.5px solid var(--border);
            border-radius: 10px; color: var(--text);
            font-family: 'Nunito', sans-serif; font-size: 14px;
            transition: all 0.2s; outline: none;
        }
        input:focus {
            border-color: var(--accent);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(74,144,217,0.12);
        }
        input::placeholder { color: var(--muted); }
        button[type="submit"] {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border: none; border-radius: 12px; color: #fff;
            font-family: 'Nunito', sans-serif; font-size: 15px; font-weight: 700;
            cursor: pointer; margin-top: 8px; transition: all 0.2s;
            box-shadow: 0 4px 15px rgba(74,144,217,0.3);
        }
        button[type="submit"]:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(74,144,217,0.4); }
        .divider { height: 1px; background: var(--border); margin: 20px 0; }
        .footer-link { text-align: center; color: var(--muted); font-size: 14px; }
        .footer-link a { color: var(--accent); text-decoration: none; font-weight: 700; }
        .footer-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <div class="card">

        {{-- LOGO INSIDE CARD --}}
        <div class="logo">
            <h1>User Auth</h1>
        </div>

        <h2 class="card-title">Create Account</h2>

        @if(session('success'))
            <div class="alert-success">✓ {{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <li>⚠ {{ $error }}</li>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/register">
            @csrf
            <div class="field">
                <label>Full Name</label>
                <input name="name" placeholder="Juan dela Cruz" required value="{{ old('name') }}">
            </div>
            <div class="field">
                <label>Email Address</label>
                <input name="email" type="email" placeholder="juan@email.com" required value="{{ old('email') }}">
            </div>
            <div class="field">
                <label>Password</label>
                <input name="password" type="password" placeholder="Min. 6 characters" required>
            </div>
            <div class="field">
                <label>Confirm Password</label>
                <input name="password_confirmation" type="password" placeholder="Re-enter password" required>
            </div>
            <button type="submit">Create Account →</button>
        </form>
        <div class="divider"></div>
        <div class="footer-link">Already have an account? <a href="/login">Login here</a></div>
    </div>
</div>
</body>
</html>