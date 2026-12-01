{{-- Menggunakan layout khusus petugas --}}
@extends('layouts.petugas')

@section('title', 'Dashboard Petugas | COURTIFY')

@section('content')

<div class="staff-dashboard">

    {{-- Header dashboard petugas --}}
    <header class="staff-topbar">

        <div>

            <span class="staff-label">OPERATIONAL OVERVIEW</span>

            <h1>Dashboard</h1>

            {{-- Menampilkan nama petugas yang sedang login --}}
            <p>
                Selamat datang,
                {{ auth()->user()->nama }}.
                Berikut ringkasan aktivitas penyewaan COURTIFY.
            </p>

        </div>

        {{-- Menampilkan tanggal saat ini --}}
        <div class="staff-date">

            <span>Tanggal</span>

            <strong>
                {{ now()->translatedFormat('d F Y') }}
            </strong>

        </div>

    </header>


    {{-- Kartu statistik booking --}}
    <section class="staff-statistics">

        {{-- Jumlah booking yang dijadwalkan hari ini --}}
        <article class="staff-stat-card">

            <div class="staff-stat-header">
                <span>Booking Hari Ini</span>
                <span class="staff-stat-icon">BK</span>
            </div>

            <h2>{{ $bookingHariIni }}</h2>

            <p>Jadwal penyewaan hari ini</p>

        </article>


        {{-- Jumlah booking yang masih menunggu pembayaran --}}
        <article class="staff-stat-card">

            <div class="staff-stat-header">
                <span>Menunggu Pembayaran</span>
                <span class="staff-stat-icon">MP</span>
            </div>

            <h2>{{ $menungguPembayaran }}</h2>

            <p>Perlu dikonfirmasi</p>

        </article>


        {{-- Jumlah booking yang pembayarannya sudah dikonfirmasi --}}
        <article class="staff-stat-card">

            <div class="staff-stat-header">
                <span>Sudah Dibayar</span>
                <span class="staff-stat-icon">BY</span>
            </div>

            <h2>{{ $bookingDibayar }}</h2>

            <p>Pembayaran terkonfirmasi</p>

        </article>


        {{-- Jumlah booking yang selesai hari ini --}}
        <article class="staff-stat-card">

            <div class="staff-stat-header">
                <span>Booking Selesai Hari Ini</span>
                <span class="staff-stat-icon">SL</span>
            </div>

            <h2>{{ $bookingSelesaiHariIni }}</h2>

            <p>Transaksi selesai hari ini</p>

        </article>

    </section>


    {{-- Bagian daftar booking terbaru --}}
    <section class="staff-booking-section">

        <div class="staff-section-heading">

            <div>
                <h2>Booking Terbaru</h2>

                <p>
                    Lima transaksi terbaru yang masuk ke sistem.
                </p>
            </div>

        </div>


        {{-- Tabel transaksi terbaru --}}
        <div class="table-responsive">

            <table class="court-table staff-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Booking</th>
                        <th>Nama Penyewa</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Menampilkan maksimal lima booking terbaru --}}
                    @forelse ($bookingTerbaru as $index => $data)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $data->kode_booking }}</strong>
                            </td>

                            <td>{{ $data->nama_penyewa }}</td>

                            <td>{{ $data->nama_lapangan }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($data->tanggal)->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ substr($data->jam_mulai, 0, 5) }}
                                -
                                {{ substr($data->jam_selesai, 0, 5) }}
                            </td>

                            <td>
                                Rp{{ number_format((float) $data->total_biaya, 0, ',', '.') }}
                            </td>

                            {{-- Menampilkan status booking --}}
                            <td>

                                <span class="booking-status status-{{ $data->status }}">
                                    {{ str_replace('_', ' ', ucfirst($data->status)) }}
                                </span>

                            </td>

                        </tr>

                    @empty

                        {{-- Ditampilkan apabila belum ada transaksi --}}
                        <tr>
                            <td colspan="8" class="empty-data">
                                Belum ada transaksi booking.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    {{-- Panel informasi tugas petugas --}}
    <section class="staff-information">

        <div>
            <span class="staff-label">COURTIFY SPORT CENTER</span>

            <h2>
                Kelola pelayanan penyewaan dengan mudah.
            </h2>

            <p>
                Pantau pemesanan, periksa pembayaran,
                dan pastikan setiap transaksi tercatat
                dengan baik dalam sistem COURTIFY.
            </p>
        </div>

        <div class="staff-decoration">
            <span>COURTIFY</span>
            <small>BOOK YOUR COURT, PLAY YOUR BEST.</small>
        </div>

    </section>

</div>

@endsection
