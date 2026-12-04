<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Система продажу авіаквитків') · SkyTicket</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Unbounded:wght@500;600;700&display=swap" rel="stylesheet">

    @vite([
    'resources/css/app.css',
    'resources/js/app.js'
    ])

    <style>
        :root {
            --ink: #0F2B46;
            --ink-2: #18395A;
            --sky: #F2F5F9;
            --paper: #FFFFFF;
            --line: #DCE3EB;
            --muted: #5D6E80;
            --signal: #FFC52E;
            --danger: #C43D3D;
            --ok: #1F7A4D;

            --font-display: 'Unbounded', 'Segoe UI', sans-serif;
            --font-body: 'Manrope', 'Segoe UI', Arial, sans-serif;
            --radius: 12px;
            --wrap: 1320px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: var(--font-body);
            font-size: 16px;
            line-height: 1.55;
            background: var(--sky);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
        }

        a { color: var(--ink); }

        :focus-visible {
            outline: 3px solid var(--signal);
            outline-offset: 2px;
        }

        .wrap {
            max-width: var(--wrap);
            margin: 0 auto;
            padding: 0 24px;
        }

        .site-header { background: var(--ink); color: #fff; }

        .topbar {
            display: flex;
            align-items: center;
            gap: 32px;
            min-height: 72px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 20px;
            color: #fff;
            text-decoration: none;
            white-space: nowrap;
        }

        .logo__mark { color: var(--signal); font-size: 22px; }

        .nav {
            display: flex;
            align-self: stretch;
            gap: 4px;
            flex: 1;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .nav a {
            display: flex;
            align-items: center;
            padding: 0 12px;
            font-size: 15px;
            font-weight: 600;
            color: #C9D6E3;
            text-decoration: none;
            white-space: nowrap;
            border-bottom: 3px solid transparent;
            border-top: 3px solid transparent;
        }

        .nav a:hover { color: #fff; }

        .nav a.is-active {
            color: #fff;
            border-bottom-color: var(--signal);
        }

        .account {
            display: flex;
            align-items: center;
            gap: 14px;
            white-space: nowrap;
        }

        .account__name { font-weight: 700; font-size: 15px; }

        .role {
            display: inline-block;
            padding: 2px 10px;
            border: 1px solid var(--signal);
            border-radius: 999px;
            color: var(--signal);
            font-size: 12px;
            font-weight: 700;
        }

        .account form { margin: 0; }

        .account a,
        .account button {
            font: inherit;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            background: none;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 8px;
            padding: 7px 14px;
            cursor: pointer;
        }

        .account a:hover,
        .account button:hover { border-color: #fff; }

        .account .account__primary {
            background: var(--signal);
            border-color: var(--signal);
            color: var(--ink);
        }

        .toolbar { background: var(--ink-2); }

        .toolbar .wrap {
            display: flex;
            gap: 4px;
            min-height: 46px;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .toolbar a {
            display: flex;
            align-items: center;
            padding: 0 12px;
            font-size: 14px;
            font-weight: 600;
            color: #C9D6E3;
            text-decoration: none;
            white-space: nowrap;
            border-bottom: 3px solid transparent;
            border-top: 3px solid transparent;
        }

        .toolbar a:hover { color: #fff; }
        .toolbar a.is-active { color: #fff; border-bottom-color: var(--signal); }

        main.wrap {
            padding-top: 40px;
            padding-bottom: 64px;
            min-height: 60vh;
        }

        main h1 {
            font-family: var(--font-display);
            font-weight: 600;
            font-size: clamp(26px, 3.4vw, 34px);
            line-height: 1.2;
            letter-spacing: -0.01em;
            margin: 0 0 20px;
            color: var(--ink);
        }

        main h2, main h3 {
            font-weight: 800;
            font-size: 20px;
            margin: 32px 0 12px;
            color: var(--ink);
        }

        main p, main ul { max-width: 72ch; }

        main ul {
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 16px 20px 16px 36px;
        }

        .lang-switcher {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            color: var(--muted);
        }

        .lang-switcher a {
            padding: 3px 10px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: var(--paper);
            text-decoration: none !important;
            font-weight: 700 !important;
            font-size: 13px;
        }

        .flash {
            margin: 0 0 24px;
            padding: 14px 18px;
            border-radius: var(--radius);
            border: 1px solid #BFE3CF;
            background: #EAF7F0;
            color: var(--ok);
            font-weight: 600;
        }

        .error, .text-danger, .invalid-feedback {
            color: var(--danger);
            font-size: 14px;
            font-weight: 600;
            margin: 4px 0 12px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 24px;
        }

        table thead { background: #F7F9FC; }

        table th {
            padding: 12px 14px;
            text-align: left;
            font-size: 13px;
            font-weight: 700;
            color: var(--muted);
            border-bottom: 1px solid var(--line);
        }

        table th a { color: var(--muted); text-decoration: none; }

        table td {
            padding: 12px 14px;
            font-size: 15px;
            border-bottom: 1px solid #EDF1F5;
            vertical-align: middle;
        }

        table tbody tr:last-child td { border-bottom: 0; }
        table tbody tr:hover { background: #F8FAFD; }

        table td a { font-weight: 700; text-decoration: none; }
        table td a:hover { text-decoration: underline; }

        .hotel-table td { white-space: nowrap; }

        .hotel-table td:nth-child(2) {
            white-space: normal;
            min-width: 220px;
            font-weight: 800;
            font-size: 15px;
        }

        .hotel-table td small {
            color: var(--muted);
            white-space: normal;
        }

        .hotel-table td:first-child a {
            display: inline-block;
            min-width: 34px;
            padding: 2px 8px;
            border-radius: 6px;
            background: #EEF2F7;
            text-align: center;
        }

        .btn-primary,
        a[href*="/flight/create"],
        a[href*="/tickets/create"],
        main button[type="submit"],
        main input[type="submit"] {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 20px;
            border: 0;
            border-radius: 10px;
            background: var(--signal);
            color: var(--ink) !important;
            font: inherit;
            font-size: 15px;
            font-weight: 800;
            text-decoration: none !important;
            cursor: pointer;
            transition: filter .15s ease;
        }

        .btn-primary:hover,
        a[href*="/flight/create"]:hover,
        a[href*="/tickets/create"]:hover,
        main button[type="submit"]:hover { filter: brightness(.95); }

        table a[href*="/tickets/create"] { padding: 7px 14px; font-size: 14px; }

        a[href$="/edit"],
        .btn-edit {
            display: inline-block;
            padding: 7px 14px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: var(--paper);
            color: var(--ink) !important;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none !important;
        }

        a[href$="/edit"]:hover, .btn-edit:hover { border-color: var(--ink); }

        main a[href$="/flight"], main a[href$="/tickets"] { font-weight: 700; }

        main form:has(input[value="DELETE"]) {
            display: inline-block;
            background: none;
            border: 0;
            padding: 0;
            margin: 0;
            max-width: none;
        }

        main form:has(input[value="DELETE"]) button {
            background: var(--paper);
            color: var(--danger) !important;
            border: 1px solid #EBC3C3;
            padding: 7px 14px;
            font-size: 14px;
        }

        main form:has(input[value="DELETE"]) button:hover {
            background: var(--danger);
            color: #fff !important;
            filter: none;
        }

        main form {
            background: var(--paper);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 28px 32px;
            max-width: 720px;
            margin: 16px 0 32px;
        }

        fieldset {
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 16px 20px 6px;
            margin: 0 0 20px;
        }

        legend { font-weight: 800; padding: 0 6px; }

        label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            margin: 16px 0 6px;
        }

        main form > label:first-of-type { margin-top: 0; }

        input[type="text"], input[type="email"], input[type="password"],
        input[type="date"], input[type="time"], input[type="number"],
        select, textarea {
            width: 100%;
            min-height: 46px;
            padding: 10px 14px;
            border: 1px solid #C9D3DE;
            border-radius: 10px;
            background: #fff;
            font: inherit;
            font-size: 15px;
            color: var(--ink);
        }

        textarea { min-height: 120px; }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--ink);
            box-shadow: 0 0 0 3px rgba(255, 197, 46, .55);
        }

        input[type="checkbox"] { accent-color: var(--ink); width: 16px; height: 16px; }

        main form button[type="submit"] { margin-top: 20px; }

        main form.filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
            gap: 4px 16px;
            align-items: end;
            max-width: none;
            padding: 20px 24px;
        }

        .filter-form label { margin-top: 0; }
        .filter-form button[type="submit"] { margin-top: 0; }
        .filter-form .btn-reset { margin-left: 10px; font-weight: 700; }

        .pagination {
            display: flex;
            gap: 6px;
            list-style: none;
            padding: 0;
            margin: 8px 0 24px;
            background: none;
            border: 0;
        }

        .pagination li a,
        .pagination li span {
            display: block;
            min-width: 38px;
            padding: 7px 12px;
            text-align: center;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: var(--paper);
            font-weight: 700;
            text-decoration: none;
        }

        .pagination li.active span { background: var(--ink); border-color: var(--ink); color: #fff; }
        .pagination li.disabled span { color: #A8B4C0; }

        .site-footer {
            background: var(--ink);
            color: #C9D6E3;
            font-size: 15px;
        }

        .site-footer .wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 10px;
            padding-top: 48px;
            padding-bottom: 48px;
        }

        .site-footer .logo {
            font-size: 22px;
            margin-bottom: 6px;
        }

        @media (max-width: 900px) {
            .topbar { flex-wrap: wrap; gap: 0 16px; padding-top: 12px; }
            .nav { order: 3; flex-basis: 100%; min-height: 48px; }
            .account { margin-left: auto; }
            .account__name { display: none; }
            main form { padding: 20px; }
            table { display: block; overflow-x: auto; }
            table th, table td { white-space: nowrap; }
        }

        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
        }
    </style>
</head>

<body>

<header class="site-header">
    <div class="wrap topbar">
        <a class="logo" href="{{ url('/') }}">
            <span class="logo__mark" aria-hidden="true">✈</span> SkyTicket
        </a>

        <nav class="nav" aria-label="Основне меню">
            <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'is-active' : '' }}">Головна</a>
            <a href="{{ route('flight.index') }}" class="{{ request()->routeIs('flight.index', 'flight.show') ? 'is-active' : '' }}">Рейси</a>
            <a href="{{ route('stats.flights') }}" class="{{ request()->routeIs('stats.flights') ? 'is-active' : '' }}">Популярні рейси</a>
            <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.index', 'blog.show') ? 'is-active' : '' }}">Блог</a>
            <a href="{{ url('/about') }}" class="{{ request()->is('about') ? 'is-active' : '' }}">Про нас</a>
            <a href="{{ url('/contact') }}" class="{{ request()->is('contact') ? 'is-active' : '' }}">Контакти</a>
        </nav>

        <div class="account">
            @auth
                <span class="account__name">{{ auth()->user()->name }}</span>
                @foreach (auth()->user()->getRoleNames() as $role)
                    <span class="role">{{ $role }}</span>
                @endforeach
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Вийти</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}">Увійти</a>
                <a href="{{ route('register') }}" class="account__primary">Реєстрація</a>
            @endguest
        </div>
    </div>

    @auth
        <nav class="toolbar" aria-label="Мої розділи">
            <div class="wrap">
                <a href="{{ route('cabinet') }}" class="{{ request()->routeIs('cabinet') ? 'is-active' : '' }}">Кабінет</a>
                @can('tickets.view-all')
                    <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*') ? 'is-active' : '' }}">Продані квитки</a>
                @elsecan('tickets.view-own')
                    <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*') ? 'is-active' : '' }}">Мої квитки</a>
                @endcan
                @can('flights.manage')
                    <a href="{{ route('flight.admin') }}" class="{{ request()->routeIs('flight.admin', 'flight.create', 'flight.edit') ? 'is-active' : '' }}">Керування рейсами</a>
                @endcan
                @canany(['createPost', 'updatePost'])
                    <a href="{{ route('blog.admin') }}" class="{{ request()->routeIs('blog.admin', 'blog.create', 'blog.edit') ? 'is-active' : '' }}">Керування блогом</a>
                @endcanany
                @can('manageFilters')
                    <a href="{{ route('filters.index') }}" class="{{ request()->routeIs('filters.*') ? 'is-active' : '' }}">Мітки блогу</a>
                @endcan
                @can('stats.view')
                    <a href="{{ route('stats.pages') }}" class="{{ request()->routeIs('stats.pages', 'stats.detail') ? 'is-active' : '' }}">Статистика</a>
                @endcan
                @role('admin')
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'is-active' : '' }}">Користувачі</a>
                @endrole
                <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'is-active' : '' }}">Профіль</a>
            </div>
        </nav>
    @endauth
</header>

<main class="wrap">
    @if (session('success'))
        <p class="flash">{{ session('success') }}</p>
    @endif
    @if (session('status'))
        <p class="flash">{{ session('status') }}</p>
    @endif

    @yield('content')
</main>

<footer class="site-footer">
    <div class="wrap">
        <span class="logo"><span class="logo__mark" aria-hidden="true">✈</span> SkyTicket</span>
        <span>Система продажу авіаквитків</span>
        <span>Виконала Сидорук Оля, РС-31</span>
    </div>
</footer>

@stack('scripts')
</body>
</html>
