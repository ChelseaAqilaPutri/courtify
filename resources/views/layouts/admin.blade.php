<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Judul halaman dapat diatur oleh setiap halaman admin --}}
    <title>@yield('title', 'Admin | COURTIFY')</title>

    {{-- Menghubungkan file CSS dan JavaScript melalui Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="admin-body">

    {{-- Pembungkus seluruh tampilan halaman admin --}}
    <div class="admin-wrapper">

        {{-- Sidebar berisi identitas dan menu navigasi --}}
        <aside class="admin-sidebar">

            {{-- Logo dan nama aplikasi --}}
            <div class="admin-brand">
                <img src="{{ asset('images/courtify-logo-login.svg') }}"
                     alt="Logo COURTIFY">

                <div>
                    <strong>COURTIFY</strong>
                    <span>SPORT CENTER</span>
                </div>
            </div>

            {{-- Informasi akun admin yang sedang login --}}
            <div class="admin-profile">

                {{-- Huruf pertama nama digunakan sebagai avatar --}}
                <div class="profile-avatar">
                    {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ auth()->user()->nama }}</strong>
                    <span>Administrator</span>
                </div>

            </div>

            {{-- Menu navigasi admin --}}
            <nav class="admin-navigation">

                <p class="nav-heading">MENU UTAMA</p>

                {{-- Menu untuk kembali ke dashboard admin --}}
                <a href="{{ route('admin.dashboard') }}"
                  class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                  <span class="nav-number">01</span>
                  <span>Dashboard</span>
                </a>
                 
                {{-- Menu untuk membuka halaman pengelolaan lapangan --}}
                <a href="{{ route('admin.lapangan.index') }}"
                  class="admin-nav-link {{ request()->routeIs('admin.lapangan.*') ? 'active' : '' }}">
                    <span class="nav-number">02</span>
                    <span>Kelola Lapangan</span>
                </a>

                {{-- Menu untuk membuka halaman pengelolaan pengguna --}}
               <a href="{{ route('admin.pengguna.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
                 <span class="nav-number">03</span>
                 <span>Kelola Pengguna</span>
               </a>

                {{-- Menu untuk melihat laporan pendapatan --}}
               <a
                 href="{{ route('admin.laporan.index') }}"
                 class="admin-nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}"
                >
                <span>04</span>
                 Laporan Pendapatan
                </a>

                {{-- Menu untuk melihat catatan aktivitas pengguna --}}
               <a
                 href="{{ route('admin.audit.index') }}"
                 class="admin-nav-link {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}"
                >
                <span>05</span>
                 Audit Log
                </a>

            </nav>

            {{-- Bagian bawah sidebar --}}
            <div class="admin-sidebar-footer">

                {{-- Form logout menggunakan metode POST --}}
                <form action="{{ route('logout') }}" method="POST">

                    {{-- Token keamanan Laravel --}}
                    @csrf

                    <button type="submit" class="admin-logout">
                        Keluar
                    </button>

                </form>

                <p>© 2026 COURTIFY</p>

            </div>

        </aside>

        {{-- Area utama untuk menampilkan isi setiap halaman admin --}}
        <main class="admin-main">

            {{-- Konten akan diisi oleh halaman yang menggunakan layout ini --}}
            @yield('content')

        </main>

    </div>

</body>
</html>
