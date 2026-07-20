<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login — Shikha Singh</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}" />
  <style>
    .login-wrap { min-height: 100vh; display: grid; place-items: center; padding: 24px; }
    .login-card { width: 100%; max-width: 400px; background: var(--surface); border: 1px solid var(--border); border-radius: 20px; padding: 40px 34px; box-shadow: var(--shadow); }
    .login-card h1 { font-family: var(--font-head); font-size: 1.5rem; margin-bottom: 4px; }
    .login-card p { color: var(--muted); font-size: 0.9rem; margin-bottom: 26px; }
    .login-card .field { margin-bottom: 18px; }
    .login-card .btn { width: 100%; justify-content: center; }
    .login-back { display: inline-block; margin-top: 18px; color: var(--faint); font-size: 0.85rem; }
    .login-back:hover { color: var(--accent-2); }
    .brand-mark.big { width: 52px; height: 52px; font-size: 1.2rem; margin-bottom: 18px; }
  </style>
</head>
<body>
  <div class="bg-glow glow-1" aria-hidden="true"></div>
  <div class="login-wrap">
    <div class="login-card">
      <span class="brand-mark big">SS</span>
      <h1>Admin Dashboard</h1>
      <p>Enter the password to view contact messages.</p>
      <form method="POST" action="{{ route('admin.login.attempt') }}">
        @csrf
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autofocus required />
          @error('password')<span class="err">{{ $message }}</span>@enderror
        </div>
        <button type="submit" class="btn btn-primary">Sign In</button>
      </form>
      <a href="{{ route('home') }}" class="login-back">← Back to portfolio</a>
    </div>
  </div>
</body>
</html>
