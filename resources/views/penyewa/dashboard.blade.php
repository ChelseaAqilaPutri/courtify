{{-- Menggunakan layout khusus penyewa --}}
@extends('layouts.penyewa')

@section('title', 'Dashboard | COURTIFY')

@section('content')

<div class="tenant-dashboard">

    {{-- Header dashboard penyewa --}}
    <header class="tenant-topbar">

        <div>

            <span class="tenant-label">TENANT OVERVIEW</span>

            <h1>Dashboard</h1>

            {{-- Menampilkan nama penyewa yang sedang login --}}
            <p>
                Selamat datang kembali,
                {{ auth()->user()->nama }}.
                Temukan dan pesan lapangan favoritmu di COURTIFY.
            </p>

        </div>

        {{-- Informasi tanggal hari ini --}}
        <div class="tenant-date-info">

            <span>Tanggal</span>

            <strong>
                {{ now()->translatedFormat('d F Y') }}
            </strong>

        </div>

    </header>


    {{-- Kartu ringkasan aktivitas penyewa --}}
    <section class="tenant-dashboard-summary">

        {{-- Total booking --}}
        <article class="tenant-summary-card">

            <div class="tenant-summary-heading">
                <span>Total Booking</span>
                <span class="tenant-summary-icon">BK</span>
            </div>

            <h2>{{ $totalBooking }}</h2>

            <p>Seluruh transaksi penyewaanmu</p>

        </article>


        {{-- Booking menunggu pembayaran --}}
        <article class="tenant-summary-card">

            <div class="tenant-summary-heading">
                <span>Menunggu Pembayaran</span>
                <span class="tenant-summary-icon">MP</span>
            </div>

            <h2>{{ $menungguPembayaran }}</h2>

            <p>Booking yang perlu diselesaikan</p>

        </article>


        {{-- Booking selesai --}}
        <article class="tenant-summary-card">

            <div class="tenant-summary-heading">
                <span>Booking Selesai</span>
                <span class="tenant-summary-icon">SL</span>
            </div>

            <h2>{{ $bookingSelesai }}</h2>

            <p>Penyewaan yang telah selesai</p>

        </article>


        {{-- Lapangan aktif --}}
        <article class="tenant-summary-card">

            <div class="tenant-summary-heading">
                <span>Lapangan Aktif</span>
                <span class="tenant-summary-icon">LP</span>
            </div>

            <h2>{{ $lapanganAktif }}</h2>

            <p>Lapangan yang dapat dipesan</p>

        </article>

    </section>


    {{-- Banner untuk mengarahkan penyewa ke jadwal lapangan --}}
    <section class="tenant-booking-banner">

        <div>

            <span>COURTIFY SPORT CENTER</span>

            <h2>
                Siap untuk pertandingan berikutnya?
            </h2>

            <p>
                Temukan lapangan yang sesuai dan pilih jadwal bermainmu.
            </p>

            {{-- Mengarahkan penyewa ke halaman jadwal --}}
            <a
                href="{{ route('penyewa.jadwal.index') }}"
                class="tenant-banner-button"
            >
                Cari Lapangan
            </a>

        </div>

        <div class="tenant-banner-decoration">
            <strong>COURTIFY</strong>
            <small>BOOK YOUR COURT, PLAY YOUR BEST.</small>
        </div>

    </section>


    {{-- Bagian booking terbaru --}}
    <section class="tenant-history-section">

        <div class="tenant-section-heading">

            <div>
                <h2>Booking Terbaru</h2>

                <p>
                    Berikut beberapa transaksi penyewaan terakhirmu.
                </p>
            </div>

            {{-- Mengarah ke seluruh riwayat booking --}}
            <a
                href="{{ route('penyewa.riwayat.index') }}"
                class="tenant-view-all"
            >
                Lihat Semua
            </a>

        </div>


        {{-- Tabel booking terbaru --}}
        <div class="table-responsive">

            <table class="court-table tenant-history-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Booking</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Menampilkan maksimal lima transaksi --}}
                    @forelse ($bookingTerbaru as $index => $data)

                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $data->kode_booking }}</strong>
                            </td>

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

                            {{-- Menampilkan status sesuai transaksi --}}
                            <td>

                                @if ($data->status === 'menunggu_pembayaran')

                                    <span class="booking-status status-menunggu_pembayaran">
                                        Menunggu Pembayaran
                                    </span>

                                @elseif ($data->status === 'dibayar')

                                    <span class="booking-status status-dibayar">
                                        Dibayar
                                    </span>

                                @elseif ($data->status === 'selesai')

                                    <span class="booking-status status-selesai">
                                        Selesai
                                    </span>

                                @else

                                    <span class="booking-status status-dibatalkan">
                                        Dibatalkan
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        {{-- Ditampilkan jika penyewa belum memiliki booking --}}
                        <tr>
                            <td colspan="7" class="empty-data">
                                Belum ada booking.
                                Silakan cari lapangan untuk memulai penyewaan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    {{-- Informasi singkat layanan COURTIFY --}}
    <section class="tenant-dashboard-information">

        <div>
            <span>COURTIFY SPORT CENTER</span>

            <h2>
                Satu tempat untuk semua kebutuhan penyewaan lapangan.
            </h2>

            <p>
                Lihat jadwal, pesan lapangan, dan pantau status
                penyewaan melalui satu sistem.
            </p>
        </div>

        <div class="tenant-information-brand">
            COURTIFY
            <small>SPORT CENTER</small>
        </div>

    </section>

</div>

@endsection
