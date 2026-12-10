<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <x-theme-script />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('Roles')) — {{ __('Antika') }}</title>
    <style>
        :root {
            --rp-bg: #f3f5f7;
            --rp-surface: #ffffff;
            --rp-ink: #1a2332;
            --rp-muted: #5b6b7c;
            --rp-line: #d8dee6;
            --rp-accent: #1b2f4d;
            --rp-accent-soft: #eef3f9;
            --rp-danger: #b42318;
            --rp-danger-soft: #fef3f2;
            --rp-warn: #b54708;
            --rp-radius: 12px;
            --rp-shadow: 0 1px 2px rgba(26, 35, 50, 0.06), 0 8px 24px rgba(26, 35, 50, 0.04);
            --rp-font: "Cairo", "Segoe UI", Arial, sans-serif;
        }

        @font-face { font-family: "Cairo"; font-weight: 200 1000; src: url("{{ asset('fonts/Cairo.ttf') }}") format("truetype"); }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: var(--rp-font);
            color: var(--rp-ink);
            background:
                radial-gradient(1200px 500px at 10% -10%, #f9ecc2 0%, transparent 55%),
                radial-gradient(900px 400px at 100% 0%, #e8eef5 0%, transparent 50%),
                var(--rp-bg);
            min-height: 100vh;
        }
        a { color: var(--rp-accent); text-decoration: none; }
        a:hover { text-decoration: underline; }

        .rp-shell { max-width: 980px; margin: 0 auto; padding: 28px 20px 48px; }
        .rp-top {
            display: flex; align-items: center; justify-content: space-between;
            gap: 16px; margin-bottom: 22px; flex-wrap: wrap;
        }
        .rp-brand { display: flex; flex-direction: column; gap: 2px; }
        .rp-brand strong { font-size: 1.25rem; letter-spacing: -0.02em; }
        .rp-brand span { color: var(--rp-muted); font-size: 0.9rem; }
        .rp-nav { display: flex; gap: 8px; flex-wrap: wrap; }
        .rp-nav a {
            display: inline-flex; align-items: center;
            padding: 8px 12px; border-radius: 999px;
            color: var(--rp-muted); background: transparent; text-decoration: none;
            border: 1px solid transparent;
        }
        .rp-nav a:hover, .rp-nav a.is-active {
            color: var(--rp-accent); background: var(--rp-accent-soft);
            border-color: #d6e2f0; text-decoration: none;
        }

        .rp-card {
            background: var(--rp-surface);
            border: 1px solid var(--rp-line);
            border-radius: var(--rp-radius);
            box-shadow: var(--rp-shadow);
            overflow: hidden;
        }
        .rp-card-head {
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px; padding: 18px 20px; border-bottom: 1px solid var(--rp-line);
            flex-wrap: wrap;
        }
        .rp-card-head h1 { margin: 0; font-size: 1.1rem; }
        .rp-card-body { padding: 20px; }

        .rp-btn {
            display: inline-flex; align-items: center; justify-content: center;
            gap: 6px; border: 1px solid transparent; border-radius: 10px;
            padding: 9px 14px; font: inherit; font-weight: 600; cursor: pointer;
            text-decoration: none; line-height: 1.2;
        }
        .rp-btn:hover { text-decoration: none; filter: brightness(0.97); }
        .rp-btn-primary { background: var(--rp-accent); color: #fff; }
        .rp-btn-secondary { background: #fff; color: var(--rp-ink); border-color: var(--rp-line); }
        .rp-btn-danger { background: var(--rp-danger-soft); color: var(--rp-danger); border-color: #f5c2c0; }
        .rp-btn-sm { padding: 6px 10px; font-size: 0.85rem; border-radius: 8px; }

        .rp-alert {
            margin-bottom: 16px; padding: 12px 14px; border-radius: 10px;
            background: var(--rp-accent-soft); color: #0b4f44; border: 1px solid #c5e4dd;
        }
        .rp-errors {
            margin-bottom: 16px; padding: 12px 14px; border-radius: 10px;
            background: var(--rp-danger-soft); color: var(--rp-danger); border: 1px solid #f5c2c0;
        }
        .rp-errors ul { margin: 0; padding-inline-start: 18px; }

        table.rp-table { width: 100%; border-collapse: collapse; }
        .rp-table th, .rp-table td {
            text-align: start; padding: 12px 14px; border-bottom: 1px solid var(--rp-line);
            vertical-align: middle;
        }
        .rp-table th { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; color: var(--rp-muted); }
        .rp-table tr:last-child td { border-bottom: 0; }
        .rp-actions { display: flex; gap: 8px; flex-wrap: wrap; }

        .rp-field { margin-bottom: 18px; }
        .rp-field label { display: block; font-weight: 600; margin-bottom: 6px; }
        .rp-field input[type="text"], .rp-field input[type="search"] {
            width: 100%; max-width: 420px; padding: 10px 12px;
            border: 1px solid var(--rp-line); border-radius: 10px; font: inherit;
            background: #fff;
        }
        .rp-field input:focus { outline: 2px solid #9fd2c7; border-color: var(--rp-accent); }

        .rp-group { margin-bottom: 18px; border: 1px solid var(--rp-line); border-radius: 12px; overflow: hidden; }
        .rp-group-title {
            padding: 10px 14px; background: #f7f9fb; font-weight: 700; font-size: 0.92rem;
            border-bottom: 1px solid var(--rp-line);
        }
        .rp-ability {
            display: grid; grid-template-columns: minmax(160px, 1.2fr) repeat(3, minmax(90px, 1fr));
            gap: 8px; align-items: center; padding: 12px 14px; border-bottom: 1px solid var(--rp-line);
        }
        .rp-ability:last-child { border-bottom: 0; }
        .rp-ability-code { color: var(--rp-muted); font-size: 0.82rem; display: block; margin-top: 2px; }
        .rp-choice {
            display: flex; align-items: center; justify-content: center; gap: 6px;
            padding: 8px; border-radius: 8px; border: 1px solid var(--rp-line); cursor: pointer;
            background: #fff; font-size: 0.85rem;
        }
        .rp-choice:has(input:checked) {
            border-color: var(--rp-accent); background: var(--rp-accent-soft); color: var(--rp-accent); font-weight: 600;
        }
        .rp-choice input { accent-color: var(--rp-accent); }

        .rp-chip {
            display: inline-flex; padding: 3px 8px; border-radius: 999px;
            background: #eef2f6; color: var(--rp-muted); font-size: 0.8rem; margin: 2px;
        }
        .rp-empty { padding: 28px; text-align: center; color: var(--rp-muted); }
        .rp-footer-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 8px; }
        .rp-search { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }

        @media (max-width: 720px) {
            .rp-ability {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            .rp-choice { justify-content: flex-start; }
        }
        /* Dark theme: same burgundy palette as resources/css/theme.css. */
        html.dark {
            color-scheme: dark;
            --rp-bg: #161013; --rp-surface: #20171b; --rp-ink: #f3eef0; --rp-muted: #9a8a90; --rp-line: #30252a;
            --rp-accent: #962f4c; --rp-accent-soft: #33161f; --rp-danger: #fca5a5; --rp-danger-soft: rgba(239, 68, 68, .15);
            --rp-shadow: none;
        }
        html.dark body { background: radial-gradient(1200px 500px at 10% -10%, #33161f 0%, transparent 55%), var(--rp-bg); }
        html.dark a, html.dark .rp-nav a:hover, html.dark .rp-nav a.is-active, html.dark .rp-choice:has(input:checked) { color: #dc8ea0; }
        html.dark .rp-nav a:hover, html.dark .rp-nav a.is-active { border-color: #5e2035; }
        html.dark :is(.rp-btn-secondary, .rp-choice, .rp-field input[type="text"], .rp-field input[type="search"]) { background: var(--rp-surface); color: var(--rp-ink); }
        html.dark :is(.rp-group-title, .rp-chip) { background: #231a1e; }
        html.dark .rp-alert { color: #6ee7b7; background: rgba(16, 185, 129, .12); border-color: #1f4d3d; }
        html.dark :is(.rp-errors, .rp-btn-danger) { border-color: #5c2323; }
        .rp-theme { width: 38px; height: 38px; border-radius: 999px; border: 1px solid var(--rp-line); background: transparent; color: var(--rp-muted); cursor: pointer; display: inline-grid; place-items: center; }
        .rp-theme:hover { color: var(--rp-ink); }
        html.dark .rp-theme .sun, html:not(.dark) .rp-theme .moon { display: block; }
        .rp-theme svg { display: none; width: 20px; height: 20px; }
    </style>
</head>
<body>
    <div class="rp-shell">
        <header class="rp-top">
            <div class="rp-brand">
                <strong>{{ __('Roles & permissions') }}</strong>
                <span>{{ __('Antika admin panel') }}</span>
            </div>
            <nav class="rp-nav">
                <a href="{{ route(config('role-permession.ui.route_name_prefix', 'role-permession.').'roles.index') }}"
                   class="{{ request()->routeIs(config('role-permession.ui.route_name_prefix', 'role-permession.').'roles.*') ? 'is-active' : '' }}">
                    {{ __('Roles') }}
                </a>
                <a href="{{ route(config('role-permession.ui.route_name_prefix', 'role-permession.').'users.index') }}"
                   class="{{ request()->routeIs(config('role-permession.ui.route_name_prefix', 'role-permession.').'users.*') ? 'is-active' : '' }}">
                    {{ __('Assign roles') }}
                </a>
                <a href="{{ route('admin.dashboard') }}">{{ __('Back to admin panel') }}</a>
                {{-- No Alpine on these pages: a plain script toggles the theme. --}}
                <button type="button" class="rp-theme" title="{{ __('Dark mode') }}" aria-label="{{ __('Dark mode') }}"
                        onclick="const d = document.documentElement.classList.toggle('dark'); localStorage.setItem('theme', d ? 'dark' : 'light')">
                    <svg class="moon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>
                    <svg class="sun" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4l1.4-1.4"/></svg>
                </button>
            </nav>
        </header>

        @if (session('role_permession_success'))
            <div class="rp-alert">{{ __(session('role_permession_success')) }}</div>
        @endif

        @if ($errors->any())
            <div class="rp-errors">
                <ul>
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
