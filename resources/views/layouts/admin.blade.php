<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Labbaik</title>
    <style>
        :root {
            --bg: #f6f7f9;
            --panel: #ffffff;
            --text: #1f2933;
            --muted: #65758b;
            --line: #d9e0e8;
            --brand: #116466;
            --brand-dark: #0b4b4d;
            --danger: #b42318;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-size: 14px;
        }
        a { color: inherit; text-decoration: none; }
        .shell { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
        .drawer { background: #102a2c; color: #f8fafc; padding: 24px 18px; }
        .brand { font-size: 20px; font-weight: 700; margin-bottom: 28px; }
        .nav { display: grid; gap: 8px; }
        .nav a {
            display: block;
            padding: 12px 14px;
            border-radius: 8px;
            color: #d8e5e6;
            font-weight: 600;
        }
        .nav a.active, .nav a:hover { background: #1c4648; color: #ffffff; }
        .main { min-width: 0; }
        .topbar {
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            background: var(--panel);
            border-bottom: 1px solid var(--line);
        }
        .content { padding: 28px; }
        .page-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }
        h1 { margin: 0; font-size: 24px; line-height: 1.2; }
        .muted { color: var(--muted); }
        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow: hidden;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 14px 16px; border-bottom: 1px solid var(--line); text-align: left; vertical-align: top; }
        th { background: #f9fafb; color: #526173; font-size: 12px; text-transform: uppercase; letter-spacing: .04em; }
        tr:last-child td { border-bottom: 0; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 8px 13px;
            border: 1px solid var(--brand);
            border-radius: 7px;
            background: var(--brand);
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
        }
        .btn.secondary { background: #ffffff; color: var(--brand); }
        .btn.danger { background: #ffffff; color: var(--danger); border-color: #f0b8b2; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; padding: 20px; }
        .form-row { display: grid; gap: 7px; }
        .form-row.full { grid-column: 1 / -1; }
        label { font-weight: 700; color: #344253; }
        input, select, textarea {
            width: 100%;
            border: 1px solid #c8d2dd;
            border-radius: 7px;
            padding: 10px 12px;
            font: inherit;
            background: #ffffff;
        }
        textarea { min-height: 110px; resize: vertical; }
        .check { display: flex; align-items: center; gap: 9px; min-height: 42px; }
        .check input { width: auto; }
        .form-actions {
            grid-column: 1 / -1;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            border-top: 1px solid var(--line);
            padding-top: 16px;
        }
        .alert { margin-bottom: 16px; padding: 12px 14px; border-radius: 7px; background: #e8f6ef; color: #17633a; border: 1px solid #b8e2ca; }
        .errors { margin-bottom: 16px; padding: 12px 14px; border-radius: 7px; background: #fff4f2; color: #991b1b; border: 1px solid #fecaca; }
        .pagination { padding: 16px; }
        @media (max-width: 820px) {
            .shell { grid-template-columns: 1fr; }
            .drawer { position: static; }
            .form-grid { grid-template-columns: 1fr; }
            .topbar, .content { padding-left: 18px; padding-right: 18px; }
        }
    </style>
</head>
<body>
    <div class="shell">
        <aside class="drawer">
            <div class="brand">Labbaik Admin</div>
            <nav class="nav" aria-label="Admin navigation">
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a>
                <a href="{{ route('admin.competitions.index') }}" class="{{ request()->routeIs('admin.competitions.*') ? 'active' : '' }}">Competitions</a>
            </nav>
        </aside>
        <main class="main">
            <header class="topbar">
                <div>
                    <strong>@yield('title', 'Admin')</strong>
                    <span class="muted">@yield('subtitle')</span>
                </div>
                <form method="post" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="btn secondary" type="submit">Logout</button>
                </form>
            </header>
            <section class="content">
                @if (session('status'))
                    <div class="alert">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="errors">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                @yield('content')
            </section>
        </main>
    </div>
</body>
</html>
