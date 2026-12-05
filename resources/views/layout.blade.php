<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#edf2ff">
    <title>@yield('title') | Mini Hadir diSini</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/hadir-mark.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/hadir.css') }}">
    <script src="{{ asset('js/hadir.js') }}" defer></script>
</head>
<body class="@yield('body-class', 'workspace')">
    <a class="skip-link" href="#konten">Lewati ke konten</a>
    @auth
        <header class="site-header shell">
            <a class="brand" href="{{ route('dashboard') }}">
                <img src="{{ asset('images/hadir-mark.svg') }}" width="43" height="43" alt="">
                <span>Mini Hadir <strong>diSini</strong></span>
            </a>
            <nav class="navigation" aria-label="Navigasi utama">
                @foreach (['dashboard' => ['Absensi', 'clock'], 'members' => ['Anggota', 'users'], 'report' => ['Rekap', 'report']] as $page => [$label, $icon])
                    <a href="{{ route($page) }}" @if(request()->routeIs($page, $page.'.*')) aria-current="page" @endif>
                        <x-icon :name="$icon" /> {{ $label }}
                    </a>
                @endforeach
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="session-form">
                @csrf
                <span class="admin-name" title="{{ auth()->user()->name }}">{{ auth()->user()->name }}</span>
                <button class="button button-quiet" type="submit" data-pending="Keluar…">
                    <x-icon name="logout" /> Keluar
                </button>
            </form>
        </header>
    @endauth
    <main id="konten" class="@yield('main-class', 'shell workspace-main')" tabindex="-1">
        @auth
            @include('partials.feedback')
        @endauth
        @yield('content')
    </main>
</body>
</html>
