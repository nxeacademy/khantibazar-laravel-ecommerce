<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Login — Khantibazar</title><meta name="robots" content="noindex,nofollow"><link rel="stylesheet" href="{{ asset('css/app.css') }}"></head>
<body class="admin-body"><section class="section narrow"><h1>🔐 Khantibazar Admin</h1>
<form method="POST" action="{{ route('admin.login') }}" class="form-card">@csrf
<label>Email<input type="email" name="email" required value="{{ old('email') }}">@error('email')<span class="err">{{ $message }}</span>@enderror</label>
<label>Password<input type="password" name="password" required></label>
<button class="btn btn-primary btn-block" type="submit">Sign in to Admin</button>
<p class="demo-note">Demo admin: admin@khantibazar.com · Admin@12345 — change before production.</p>
</form></section></body></html>
