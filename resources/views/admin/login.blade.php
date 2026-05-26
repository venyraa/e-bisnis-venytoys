<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Login</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;background:#f5f5f5}
        .wrap{max-width:400px;margin:80px auto;padding:24px;background:#fff;border-radius:6px;box-shadow:0 4px 12px rgba(0,0,0,.08)}
        .field{margin-bottom:12px}
        label{display:block;margin-bottom:4px;font-weight:600}
        input[type=text],input[type=password]{width:100%;padding:8px;border:1px solid #ddd;border-radius:4px}
        button{padding:10px 14px;background:#2563eb;color:#fff;border:0;border-radius:4px;cursor:pointer}
        .error{color:#b91c1c;margin-bottom:12px}
    </style>
</head>
<body>
<div class="wrap">
    <h2>Admin Login</h2>

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf
        <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" required>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>
        </div>

        <div class="field">
            <label><input type="checkbox" name="remember"> Remember me</label>
        </div>

        <div>
            <button type="submit">Login</button>
        </div>
    </form>
</div>
</body>
</html>
