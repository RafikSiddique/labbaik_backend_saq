<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Labbaik</title>
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            background: #f6f7f9;
            color: #1f2933;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        .login {
            width: min(420px, calc(100vw - 32px));
            background: #ffffff;
            border: 1px solid #d9e0e8;
            border-radius: 8px;
            padding: 28px;
        }
        h1 { margin: 0 0 6px; font-size: 24px; }
        p { margin: 0 0 22px; color: #65758b; }
        .row { display: grid; gap: 7px; margin-bottom: 16px; }
        label { font-weight: 700; }
        input { border: 1px solid #c8d2dd; border-radius: 7px; padding: 11px 12px; font: inherit; }
        button {
            width: 100%;
            min-height: 42px;
            border: 0;
            border-radius: 7px;
            background: #116466;
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
        }
        .error { margin-bottom: 16px; color: #991b1b; }
        .hint { margin-top: 16px; color: #65758b; font-size: 13px; }
    </style>
</head>
<body>
    <form class="login" method="post" action="{{ route('admin.login.submit') }}">
        @csrf
        <h1>Admin Login</h1>
        <p>Use the dummy credentials to manage Labbaik.</p>
        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        <div class="row">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autofocus>
        </div>
        <div class="row">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" value="{{ $password }}" required>
        </div>
        <button type="submit">Login</button>
        <div class="hint">Email: {{ $email }} | Password: {{ $password }}</div>
    </form>
</body>
</html>
