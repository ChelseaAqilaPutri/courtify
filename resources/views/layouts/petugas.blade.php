<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Judul setiap halaman petugas --}}
    <title>@yield('title', 'Petugas | COURTIFY')</title>

    {{-- Menghubungkan CSS dan JavaScript melalui Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="staff-body">

    {{-- Pembungkus sidebar dan halaman utama --}}
    <div class="staff-wrapper">

        {{-- Sidebar navigasi petugas --}}
        <aside class="staff-sidebar">

            {{-- Identitas COURTIFY --}}
            <div class="staff-brand">

                <img
                    src="{{ asset('images/courtify-logo-login.svg') }}"
                    alt="Logo COURTIFY"
                >

                <div>
                    <strong>COURTIFY</strong>
                    <span>SPORT CENTER</span>
                </div>

            </div>


            {{-- Informasi akun petugas --}}
            <div class="staff-profile">

                {{-- Avatar menggunakan huruf pertama nama petugas --}}
                <div class="staff-avatar">
                    {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->nama }}</strong>
                    <span>Petugas</span>
                </div>

            </div>


            {{-- Menu navigasi petugas --}}
            <nav class="staff-navigation">

                <p class="staff-nav-heading">MENU UTAMA</p>

                {{-- Dashboard petugas --}}
                <a
                    href="{{ route('petugas.dashboard') }}"
                    class="staff-nav-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}"
                >
                    <span>01</span>
                    Dashboard
                </a>

                {{-- Menu Kelola Booking hanya aktif pada halaman daftar transaksi --}}
                <a
                 href="{{ route('petugas.booking.index') }}"
                 class="staff-nav-link {{ request()->routeIs('petugas.booking.index') ? 'active' : '' }}"
                >
               <span>02</span>
                 Kelola Booking
                </a>

                {{-- Menu untuk membuat booking atas nama penyewa --}}
                <a
                  href="{{ route('petugas.booking.create') }}"
                  class="staff-nav-link {{ request()->routeIs('petugas.booking.create') ? 'active' : '' }}"
                >
                <span>03</span>
                 Buat Booking
               </a>

                {{-- Menu untuk melihat jadwal seluruh lapangan --}}
                <a
                  href="{{ route('petugas.jadwal.index') }}"
                  class="staff-nav-link {{ request()->routeIs('petugas.jadwal.*') ? 'active' : '' }}"
                >
                <span>04</span>
                 Jadwal Lapangan
                </a>

            </nav>


            {{-- Bagian bawah sidebar --}}
            <div class="staff-sidebar-footer">

                {{-- Form untuk mengakhiri sesi petugas --}}
                <form action="{{ route('logout') }}" method="POST">

                    @csrf

                    <button type="submit" class="staff-logout">
                        Keluar
                    </button>

                </form>

                <p>© 2026 COURTIFY</p>

            </div>

        </aside>


        {{-- Konten utama setiap halaman petugas --}}
        <main class="staff-main">

            @yield('content')

        </main>

    </div>

</body>
</html>
