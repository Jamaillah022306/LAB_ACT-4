<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f0f7ff; --card: #ffffff; --accent: #4a90d9; --accent2: #6db8f7;
            --accent-light: #e8f3fd; --text: #1e3a5f; --muted: #7a9cbf;
            --border: #d6e8f7; --success: #2e9e6b; --success-bg: #edfaf4;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh; background: var(--bg);
            font-family: 'Nunito', sans-serif; color: var(--text);
            background-image:
                radial-gradient(ellipse at 10% 30%, rgba(74,144,217,0.1) 0%, transparent 55%),
                radial-gradient(ellipse at 90% 70%, rgba(109,184,247,0.08) 0%, transparent 50%);
        }
        nav {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 40px;
            background: rgba(255,255,255,0.85); border-bottom: 1px solid var(--border);
            backdrop-filter: blur(12px); position: sticky; top: 0; z-index: 10;
            box-shadow: 0 2px 12px rgba(74,144,217,0.08);
        }
        .nav-brand { display: flex; align-items: center; gap: 10px; }
        .nav-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            font-size: 16px; box-shadow: 0 4px 12px rgba(74,144,217,0.25);
        }
        .nav-brand span { font-family: 'Playfair Display', serif; font-size: 18px; color: var(--text); }
        .nav-user { display: flex; align-items: center; gap: 12px; }
        .nav-email {
            color: #1a1a1a; font-size: 13px; font-weight: 600;
            background: var(--accent-light); padding: 6px 12px;
            border-radius: 20px; border: 1px solid var(--border);
        }
        .btn-logout {
            padding: 8px 18px; background: #fff0f0; border: 1px solid #f5c6c6;
            border-radius: 8px; color: #e05c5c;
            font-family: 'Nunito', sans-serif; font-size: 13px; font-weight: 600;
            cursor: pointer; transition: all 0.2s;
        }
        .btn-logout:hover { background: #e05c5c; color: #fff; border-color: #e05c5c; }
        main { max-width: 900px; margin: 0 auto; padding: 48px 24px; animation: fadeUp 0.55s ease both; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .greeting { margin-bottom: 36px; }
        .greeting-tag {
            display: block; color: #1a1a1a;
            font-size: 24px; font-weight: 700;
            margin-bottom: 8px;
            font-family: 'Playfair Display', serif;
        }
        .greeting h1 { font-family: 'Playfair Display', serif; font-size: 36px; line-height: 1.2; margin-bottom: 8px; }
        .greeting h1 span { color: var(--accent); }
        .greeting p { color: var(--muted); font-size: 15px; }
        .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 20px; }
        .info-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 16px; padding: 24px;
            box-shadow: 0 2px 12px rgba(74,144,217,0.06);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .info-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(74,144,217,0.14); }
        .card-icon { font-size: 28px; margin-bottom: 14px; }
        .card-label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.8px; color: var(--muted); font-weight: 700; margin-bottom: 6px; }
        .card-value { font-size: 15px; font-weight: 600; color: var(--text); word-break: break-all; }
        .status-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--success-bg); border: 1px solid #b2e8d2;
            color: var(--success); font-size: 13px; font-weight: 700;
            padding: 5px 12px; border-radius: 20px;
        }
        .dot { width: 7px; height: 7px; background: var(--success); border-radius: 50%; animation: pulse 2s infinite; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.3} }
        .welcome-banner {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 18px; padding: 28px 32px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 8px 24px rgba(74,144,217,0.25); color: #fff;
        }
        .welcome-banner h3 { font-family: 'Playfair Display', serif; font-size: 20px; margin-bottom: 6px; }
        .welcome-banner p { font-size: 14px; opacity: 0.85; }
        .banner-emoji { font-size: 48px; }
    </style>
</head>
<body>
    <nav>
        <div class="nav-brand">
            <span>User Auth</span>
        </div>
        <div class="nav-user">
            <span class="nav-email">{{ auth()->user()->email }}</span>
            <form method="POST" action="/logout" style="display:inline">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>
    <main>
        <div class="greeting">
            <div class="greeting-tag">Dashboard</div>
            <h1>Welcome back, <span>{{ auth()->user()->name }}!</span></h1>
            <p>You are successfully authenticated. Here's your account overview.</p>
        </div>
        <div class="cards">
            <div class="info-card">
                <div class="card-icon">👤</div>
                <div class="card-label">Full Name</div>
                <div class="card-value">{{ auth()->user()->name }}</div>
            </div>
            <div class="info-card">
                <div class="card-icon">✉️</div>
                <div class="card-label">Email Address</div>
                <div class="card-value">{{ auth()->user()->email }}</div>
            </div>
            <div class="info-card">
                <div class="card-icon">🛡️</div>
                <div class="card-label">Session Status</div>
                <div class="card-value">
                    <span class="status-badge"><span class="dot"></span> Active</span>
                </div>
            </div>
        </div>
        <div class="welcome-banner">
            <div>
                <h3>You're all set!</h3>
                <p>Your account is protected with session-based authentication and middleware.</p>
            </div>
            <div class="banner-emoji">🎉</div>
        </div>
    </main>
</body>
</html>