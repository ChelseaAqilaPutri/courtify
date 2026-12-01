{{-- Menggunakan layout khusus admin --}}
@extends('layouts.admin')

{{-- Mengatur judul tab browser --}}
@section('title', 'Dashboard Admin | COURTIFY')

@section('content')

<div class="admin-dashboard">

    {{-- Bagian header dashboard --}}
    <header class="admin-topbar">

        <div>

            <span class="dashboard-label">OVERVIEW</span>

            <h1>Dashboard</h1>

            {{-- Menampilkan nama admin yang sedang login --}}
            <p>
                Selamat datang kembali,
                {{ auth()->user()->nama }}.
                Berikut ringkasan aktivitas COURTIFY.
            </p>

        </div>

        {{-- Menampilkan tanggal saat ini --}}
        <div class="dashboard-date">
            <span>Tanggal</span>

            <strong>
                {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            </strong>
        </div>

    </header>


    {{-- Bagian kartu statistik dashboard --}}
    <section class="admin-statistics">

        {{-- Jumlah lapangan yang berstatus aktif --}}
        <article class="stat-card">

            <div class="stat-card-header">
                <span>Lapangan Aktif</span>
                <span class="stat-icon">LP</span>
            </div>

            <h2>{{ $totalLapangan }}</h2>

            <p>Lapangan tersedia</p>

        </article>


        {{-- Jumlah seluruh pengguna yang terdaftar --}}
        <article class="stat-card">

            <div class="stat-card-header">
                <span>Total Pengguna</span>
                <span class="stat-icon">PG</span>
            </div>

            <h2>{{ $totalPengguna }}</h2>

            <p>Pengguna terdaftar</p>

        </article>


        {{-- Jumlah booking yang dibuat pada hari ini --}}
        <article class="stat-card">

            <div class="stat-card-header">
                <span>Booking Hari Ini</span>
                <span class="stat-icon">BK</span>
            </div>

            <h2>{{ $bookingHariIni }}</h2>

            <p>Transaksi hari ini</p>

        </article>


        {{-- Jumlah booking yang masih menunggu pembayaran --}}
        <article class="stat-card">

            <div class="stat-card-header">
                <span>Menunggu Pembayaran</span>
                <span class="stat-icon">MP</span>
            </div>

            <h2>{{ $bookingMenunggu }}</h2>

            <p>Perlu konfirmasi petugas</p>

        </article>

    </section>


    {{-- Bagian informasi dan sambutan admin --}}
    <section class="admin-welcome">

        <div class="welcome-content">

            <span class="welcome-label">
                COURTIFY SPORT CENTER
            </span>

            <h2>
                Kelola operasional lapangan dengan mudah.
            </h2>

            <p>
                Pantau aktivitas penyewaan, kelola informasi lapangan,
                atur tarif, dan lihat laporan pendapatan melalui
                satu sistem terintegrasi.
            </p>

        </div>

        {{-- Dekorasi identitas aplikasi --}}
        <div class="welcome-decoration">

            <span>COURTIFY</span>

            <small>
                BOOK YOUR COURT, PLAY YOUR BEST.
            </small>

        </div>

    </section>

</div>

@endsection
