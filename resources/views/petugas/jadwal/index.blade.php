{{-- Menggunakan layout khusus petugas --}}
@extends('layouts.petugas')

@section('title', 'Jadwal Lapangan | COURTIFY')

@section('content')

<div class="staff-dashboard">

    {{-- Header halaman jadwal --}}
    <header class="staff-topbar">

        <div>
            <span class="staff-label">COURT SCHEDULE</span>

            <h1>Jadwal Lapangan</h1>

            <p>
                Pantau ketersediaan dan aktivitas penyewaan setiap lapangan.
            </p>
        </div>

        {{-- Informasi tanggal yang sedang dipilih --}}
        <div class="staff-date">

            <span>Tanggal Jadwal</span>

            <strong>
                {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
            </strong>

        </div>

    </header>


    {{-- Filter tanggal jadwal --}}
    <section class="staff-schedule-filter">

        <form
            action="{{ route('petugas.jadwal.index') }}"
            method="GET"
        >

            <div class="staff-filter-info">

                <label for="tanggal">Pilih Tanggal</label>

                <p>
                    Pilih tanggal untuk melihat jadwal setiap lapangan.
                </p>

            </div>

            <div class="staff-filter-controls">

                {{-- Mengirim tanggal yang dipilih ke controller --}}
                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    value="{{ $tanggal }}"
                    min="{{ today()->toDateString() }}"
                    required
                >

                <button type="submit" class="tenant-button">
                    Tampilkan Jadwal
                </button>

            </div>

        </form>

    </section>


    {{-- Ringkasan jadwal --}}
    <section class="staff-schedule-summary">

        <article>
            <span>Total Lapangan Aktif</span>
            <h2>{{ $jadwal->count() }}</h2>
            <p>Lapangan yang dapat disewa</p>
        </article>

        <article>
            <span>Booking Hari Ini</span>
            <h2>{{ $totalBookingTanggal }}</h2>
            <p>Transaksi pada tanggal terpilih</p>
        </article>

        <article>
            <span>Slot Tersedia</span>
            <h2>{{ $jadwal->sum('jumlah_tersedia') }}</h2>
            <p>Waktu yang masih dapat dipesan</p>
        </article>

    </section>


    {{-- Keterangan status slot waktu --}}
    <section class="staff-schedule-legend">

        <div>
            <span class="staff-legend-dot available"></span>
            <span>Tersedia</span>
        </div>

        <div>
            <span class="staff-legend-dot occupied"></span>
            <span>Terisi</span>
        </div>

        <div>
            <span class="staff-legend-dot passed"></span>
            <span>Lewat</span>
        </div>

    </section>


    {{-- Daftar seluruh lapangan aktif --}}
    <section class="staff-schedule-section">

        <div class="staff-section-heading">

            <div>
                <h2>Daftar Jadwal Lapangan</h2>

                <p>
                    Jadwal operasional dan pemesanan berdasarkan tanggal pilihan.
                </p>
            </div>

        </div>


        {{-- Memeriksa ketersediaan data lapangan --}}
        @if ($jadwal->isEmpty())

            <div class="schedule-empty">
                <h3>Belum Ada Lapangan Aktif</h3>

                <p>
                    Tidak ada lapangan aktif yang dapat ditampilkan.
                </p>
            </div>

        @else

            {{-- Susunan kartu lapangan --}}
            <div class="staff-schedule-grid">

                @foreach ($jadwal as $data)

                    <article class="staff-schedule-card">

                        {{-- Foto lapangan --}}
                        <div class="staff-schedule-image">

                            @if ($data->gambar)

                                <img
                                    src="{{ asset('storage/' . $data->gambar) }}"
                                    alt="{{ $data->nama_lapangan }}"
                                >

                            @else

                                {{-- Gambar pengganti jika foto belum tersedia --}}
                                <div class="staff-image-placeholder">
                                    <span>COURTIFY</span>
                                    <small>SPORT CENTER</small>
                                </div>

                            @endif

                        </div>


                        {{-- Informasi lapangan --}}
                        <div class="staff-schedule-body">

                            <div class="staff-court-heading">

                                <div>
                                    <span class="staff-court-category">
                                        {{ ucfirst($data->nama_jenis) }}
                                    </span>

                                    <h3>{{ $data->nama_lapangan }}</h3>
                                </div>

                                {{-- Label lapangan aktif --}}
                                <span class="staff-court-status">
                                    Aktif
                                </span>

                            </div>


                            {{-- Jam operasional dan lampu --}}
                            <div class="staff-court-information">

                                <div>
                                    <span>Jam Operasional</span>

                                    <strong>
                                        {{ substr($data->jam_buka, 0, 5) }}
                                        -
                                        {{ substr($data->jam_tutup, 0, 5) }}
                                    </strong>
                                </div>

                                <div>
                                    <span>Mulai Penggunaan Lampu</span>

                                    <strong>
                                        {{ substr($data->jam_mulai_lampu, 0, 5) }}
                                    </strong>
                                </div>

                            </div>


                            {{-- Ringkasan ketersediaan slot --}}
                            <div class="staff-slot-summary">

                                <span>
                                    {{ $data->jumlah_tersedia }} Tersedia
                                </span>

                                <span>
                                    {{ $data->jumlah_terisi }} Terisi
                                </span>

                                <span>
                                    {{ $data->jumlah_lewat }} Lewat
                                </span>

                            </div>


                            {{-- Daftar slot jadwal setiap jam --}}
                            <div class="staff-time-section">

                                <h4>Ketersediaan Waktu</h4>

                                <div class="staff-time-grid">

                                    @foreach ($data->slot_waktu as $slot)

                                        {{-- Menampilkan slot berdasarkan statusnya --}}
                                        <div
                                            class="staff-time-slot staff-slot-{{ $slot['status'] }}"
                                            @if ($slot['booking'])
                                                title="Booking: {{ $slot['booking']->kode_booking }} | Penyewa: {{ $slot['booking']->nama_penyewa }}"
                                            @endif
                                        >

                                            <span>
                                                {{ $slot['jam_mulai'] }}
                                                -
                                                {{ $slot['jam_selesai'] }}
                                            </span>

                                            @if ($slot['status'] === 'tersedia')

                                                <strong>Tersedia</strong>

                                            @elseif ($slot['status'] === 'terisi')

                                                <strong>Terisi</strong>

                                                {{-- Menampilkan nama penyewa pada slot terisi --}}
                                                <small>
                                                    {{ $slot['booking']->nama_penyewa }}
                                                </small>

                                            @else

                                                <strong>Lewat</strong>

                                            @endif

                                        </div>

                                    @endforeach

                                </div>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        @endif

    </section>

</div>

@endsection
