<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Petugas') | SampahKu</title>
    <link rel="stylesheet" href="{{ asset('css/petugas.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ Route::has('dashboard') ? route('dashboard') : url('/') }}">
                SampahKu
            </a>

            <nav class="main-nav" aria-label="Menu petugas">
                @php
                    $menu = [
                        'Nasabah' => 'customer-accounts.index',
                        'Setor Sampah' => 'deposits.index',
                        'Tukar Poin' => 'redemptions.index',
                    ];
                @endphp

                @foreach ($menu as $label => $routeName)
                    @if (Route::has($routeName))
                        <a href="{{ route($routeName) }}"
                            @if (request()->routeIs($routeName)) aria-current="page" @endif>
                            {{ $label }}
                        </a>
                    @else
                        <span class="nav-unavailable">{{ $label }}</span>
                    @endif
                @endforeach

                <details class="nav-dropdown">
                    <summary>Kelola Data</summary>
                    <div class="nav-dropdown-menu">
                        @if (Route::has('waste-categories.index'))
                            <a href="{{ route('waste-categories.index') }}">Kategori Sampah</a>
                        @else
                            <span class="nav-unavailable">Kategori Sampah</span>
                        @endif

                        @if (Route::has('reward-items.index'))
                            <a href="{{ route('reward-items.index') }}">Katalog Sembako</a>
                        @else
                            <span class="nav-unavailable">Katalog Sembako</span>
                        @endif
                    </div>
                </details>

                @if (Route::has('reports.index'))
                    <a href="{{ route('reports.index') }}"
                        @if (request()->routeIs('reports.index')) aria-current="page" @endif>
                        Laporan
                    </a>
                @else
                    <span class="nav-unavailable">Laporan</span>
                @endif
            </nav>

            @auth
                <div class="account">
                    <span>{{ auth()->user()->name }}</span>

                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Keluar</button>
                        </form>
                    @endif
                </div>
            @endauth
        </div>
    </header>

    <main class="page-content">
        @yield('content')
    </main>
</body>
</html>