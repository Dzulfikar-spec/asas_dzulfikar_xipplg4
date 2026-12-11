<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Pelanggaran Siswa')</title>

    @vite(['resources/css/style.css'])
</head>

<body>

<div class="app">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">S</div>

            <div>
                <strong>SI PELANGGARAN</strong>
                <small>Sistem Data Siswa</small>
            </div>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ route('dashboard') }}" class="menu-link">
            ▦ Dashboard
        </a>

        <a href="{{ route('siswa') }}" class="menu-link">
            ♙ Data Siswa
        </a>

        <a href="{{ route('guru') }}" class="menu-link">
            ♙ Data Guru
        </a>

        <a href="{{ route('mapel') }}" class="menu-link">
            ▤ Mata Pelajaran
        </a>

        <a href="{{ route('pelanggaran') }}" class="menu-link">
            ⚑ Data Pelanggaran
        </a>

        <a href="{{ route('tambah-pelanggaran') }}" class="menu-link">
            ＋ Tambah Pelanggaran
        </a>

        <a href="{{ route('riwayat') }}" class="menu-link">
            ◷ Riwayat
        </a>

        <a href="{{ route('laporan') }}" class="menu-link">
            ▤ Laporan
        </a>

        <div class="menu-label">LAINNYA</div>

        <a href="{{ route('profil') }}" class="menu-link">
            ♙ Profil
        </a>

        <div class="sidebar-bottom">

            <div class="user-mini">

                @if(session('profil_admin.foto'))

                    <img
                        src="{{ asset('storage/'.session('profil_admin.foto')) }}"
                        style="width:39px;height:39px;
                        border-radius:12px;object-fit:cover"
                    >

                @else

                    <div class="avatar">
                        {{ strtoupper(substr(session('profil_admin.nama', 'Administrator'), 0, 1)) }}
                    </div>

                @endif

                <div>
                    <strong>
                        {{ session('profil_admin.nama', 'Administrator') }}
                    </strong>

                    <small>
                        {{ session('profil_admin.jabatan', 'Admin Sekolah') }}
                    </small>
                </div>

            </div>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" class="logout-button">
        Keluar
    </button>
</form>
            </a>

        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div>
                <h2>@yield('heading', 'Dashboard')</h2>

                <p>
                    Selamat datang di Sistem Pelanggaran Siswa
                </p>
            </div>

            <div class="topbar-right">

                <span class="notification">♧</span>

                @if(session('profil_admin.foto'))

                    <img
                        src="{{ asset('storage/'.session('profil_admin.foto')) }}"
                        style="width:39px;height:39px;
                        border-radius:12px;object-fit:cover"
                    >

                @else

                    <div class="avatar">
                        {{ strtoupper(substr(session('profil_admin.nama', 'Administrator'), 0, 1)) }}
                    </div>

                @endif

            </div>

        </header>

        <section class="page-content">
            @yield('content')
        </section>

    </main>

</div>

</body>
</html>
