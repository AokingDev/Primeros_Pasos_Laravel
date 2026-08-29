<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestión de Tareas')</title>
    <style>
        :root {
            --blue-900: #0b2447;
            --blue-800: #14336b;
            --blue-700: #1c4587;
            --blue-600: #2563eb;
            --blue-500: #3b82f6;
            --blue-100: #dbeafe;
            --blue-50: #eff6ff;
            --slate-100: #eef2f7;
            --slate-600: #4b5d75;
            --success: #0f9d6b;
            --success-bg: #d9f5e9;
            --danger: #d64545;
            --danger-bg: #fbe2e2;
            --pending-bg: #fef3c7;
            --pending-text: #92622a;
        }
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--slate-100);
            color: var(--blue-900);
            margin: 0;
            padding: 0;
        }
        header {
            background: linear-gradient(135deg, var(--blue-900), var(--blue-700));
            color: #fff;
            padding: 1rem 2rem;
            box-shadow: 0 2px 6px rgba(11, 36, 71, 0.25);
        }
        header a {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.25rem;
        }
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .card {
            background: #fff;
            border: 1px solid var(--blue-100);
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(28, 69, 135, 0.08);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead th {
            background: var(--blue-50);
            color: var(--blue-800);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        th, td {
            text-align: left;
            padding: 0.75rem;
            border-bottom: 1px solid var(--blue-100);
        }
        tbody tr:hover { background: var(--blue-50); }
        .btn {
            display: inline-block;
            padding: 0.4rem 0.9rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            cursor: pointer;
            border: none;
            transition: filter 0.15s ease;
        }
        .btn:hover { filter: brightness(0.92); }
        .btn-primary { background: var(--blue-600); color: #fff; }
        .btn-secondary { background: var(--blue-100); color: var(--blue-800); }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-success { background: var(--success); color: #fff; }
        form.inline { display: inline; }
        .actions { display: flex; gap: 0.5rem; align-items: center; }
        input[type=text], textarea {
            width: 100%;
            padding: 0.6rem;
            border: 1px solid #b9d0ef;
            border-radius: 6px;
            font-size: 1rem;
            background: #fff;
            color: var(--blue-900);
        }
        input[type=text]:focus, textarea:focus {
            outline: none;
            border-color: var(--blue-600);
            box-shadow: 0 0 0 3px var(--blue-100);
        }
        label {
            display: block;
            margin-bottom: 0.4rem;
            font-weight: 600;
            color: var(--blue-800);
        }
        .field { margin-bottom: 1.2rem; }
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }
        .alert-success { background: var(--success-bg); color: #0d6b4a; }
        .alert-danger { background: var(--danger-bg); color: #9c2b2b; }
        .badge {
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .badge-done { background: var(--success-bg); color: #0d6b4a; }
        .badge-pending { background: var(--pending-bg); color: var(--pending-text); }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        h1 { margin: 0; font-size: 1.5rem; color: var(--blue-900); }
        p strong { color: var(--blue-800); }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('tasks.index') }}">Gestión de Tareas</a>
    </header>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin:0; padding-left:1.2rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
