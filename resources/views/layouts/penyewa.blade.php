<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Judul halaman dapat diatur dari masing-masing halaman penyewa --}}
    <title>@yield('title', 'Penyewa | COURTIFY')</title>

    {{-- Memuat CSS dan JavaScript melalui Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="tenant-body">

    {{-- Pembungkus seluruh halaman penyewa --}}
    <div class="tenant-wrapper">

        {{-- Sidebar navigasi penyewa --}}
        <aside class="tenant-sidebar">

            {{-- Identitas aplikasi COURTIFY --}}
            <div class="tenant-brand">

                <img src="{{ asset('images/courtify-logo-login.svg') }}"
                     alt="Logo COURTIFY">

                <div>
                    <strong>COURTIFY</strong>
                    <span>SPORT CENTER</span>
                </div>

            </div>


            {{-- Informasi akun penyewa --}}
            <div class="tenant-profile">

                {{-- Mengambil huruf pertama dari nama pengguna --}}
                <div class="tenant-avatar">
                    {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->nama }}</strong>
                    <span>Penyewa</span>
                </div>

            </div>


            {{-- Menu navigasi penyewa --}}
            <nav class="tenant-navigation">

                <p class="tenant-nav-heading">MENU UTAMA</p>

                {{-- Menu dashboard penyewa --}}
                <a href="{{ route('penyewa.dashboard') }}"
                   class="tenant-nav-link {{ request()->routeIs('penyewa.dashboard') ? 'active' : '' }}">

                    <span class="tenant-nav-number">01</span>
                    <span>Dashboard</span>

                </a>

                {{-- Menu jadwal lapangan --}}
                <a href="{{ route('penyewa.jadwal.index') }}"
                   class="tenant-nav-link {{ request()->routeIs('penyewa.jadwal.*') ? 'active' : '' }}">

                    <span class="tenant-nav-number">02</span>
                    <span>Jadwal Lapangan</span>

                </a>

                {{-- Menu untuk membuka riwayat transaksi penyewa --}}
                <a href="{{ route('penyewa.riwayat.index') }}"
                  class="tenant-nav-link {{ request()->routeIs('penyewa.riwayat.*') || request()->routeIs('penyewa.booking.show') ? 'active' : '' }}">
                  <span class="tenant-nav-number">03</span>
                 <span>Riwayat Booking</span>
                </a>

                {{-- Menu untuk melihat dan mengubah profil penyewa --}}
                <a
                 href="{{ route('penyewa.profil') }}"
                 class="tenant-nav-link {{ request()->routeIs('penyewa.profil') ? 'active' : '' }}"
                >
               <span>04</span>
               Profil Saya
               </a>

                </a>

            </nav>


            {{-- Bagian bawah sidebar --}}
            <div class="tenant-sidebar-footer">

                {{-- Form logout penyewa --}}
                <form action="{{ route('logout') }}" method="POST">

                    @csrf

                    <button type="submit" class="tenant-logout">
                        Keluar
                    </button>

                </form>

                <p>© 2026 COURTIFY</p>

            </div>

        </aside>


        {{-- Area utama untuk menampilkan halaman penyewa --}}
        <main class="tenant-main">

            @yield('content')

        </main>

    </div>

</body>
</html>

