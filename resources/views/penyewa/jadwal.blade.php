{{-- Menggunakan layout khusus untuk penyewa --}}
@extends('layouts.penyewa')

@section('title', 'Jadwal Lapangan | COURTIFY')

@section('content')

<div class="tenant-dashboard">

    {{-- Header halaman jadwal --}}
    <header class="tenant-topbar">

        <div>
            <span class="tenant-label">COURT AVAILABILITY</span>

            <h1>Jadwal Lapangan</h1>

            <p>
                Temukan lapangan dan pilih waktu bermain
                sesuai jadwal yang tersedia.
            </p>
        </div>

        {{-- Informasi tanggal yang sedang dipilih --}}
        <div class="tenant-date-info">
            <span>Tanggal Jadwal</span>

            <strong>
                {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
            </strong>
        </div>

    </header>


        {{-- Menampilkan pesan jika booking berhasil dibuat --}}
    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}

            {{-- Menampilkan kode transaksi yang berhasil dibuat --}}
            @if (session('kode_booking'))
                <strong>
                    Kode Booking: {{ session('kode_booking') }}
                </strong>
            @endif
        </div>
    @endif

    {{-- Menampilkan pesan jika terjadi kesalahan --}}
    @if (session('error'))
        <div class="error-alert">
            {{ session('error') }}
        </div>
    @endif


    {{-- Form untuk memilih tanggal penyewaan --}}
    <section class="date-filter-card">

        <form action="{{ route('penyewa.jadwal.index') }}"
              method="GET"
              class="date-filter-form">

            <div class="date-filter-info">

                <label for="tanggal">Pilih Tanggal Bermain</label>

                <p>
                    Pilih tanggal untuk melihat ketersediaan lapangan.
                </p>

            </div>

            {{-- Input tanggal dengan tanggal hari ini sebagai batas minimum --}}
            <div class="date-filter-control">

                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    value="{{ $tanggal }}"
                    min="{{ now()->toDateString() }}"
                    required
                >

                {{-- Tombol untuk menampilkan jadwal sesuai tanggal --}}
                <button type="submit" class="tenant-button">
                    Tampilkan Jadwal
                </button>

            </div>

        </form>

    </section>


    {{-- Keterangan warna status slot waktu --}}
    <section class="schedule-legend">

        <div>
            <span class="legend-dot legend-available"></span>
            <span>Tersedia</span>
        </div>

        <div>
            <span class="legend-dot legend-occupied"></span>
            <span>Terisi</span>
        </div>

    </section>


    {{-- Daftar seluruh lapangan yang aktif --}}
    <section class="schedule-section">

        <div class="schedule-section-heading">

            <div>
                <h2>Pilih Lapangan</h2>

                <p>
                    Berikut jadwal lapangan pada tanggal yang dipilih.
                </p>
            </div>

            {{-- Menampilkan jumlah lapangan aktif --}}
            <span class="schedule-total">
                {{ $jadwal->count() }} Lapangan
            </span>

        </div>


        {{-- Memeriksa apakah ada lapangan yang tersedia --}}
        @if ($jadwal->isEmpty())

            <div class="schedule-empty">
                <h3>Belum Ada Lapangan Tersedia</h3>

                <p>
                    Saat ini belum ada lapangan aktif yang dapat ditampilkan.
                </p>
            </div>

        @else

            {{-- Menampilkan setiap lapangan dalam bentuk kartu --}}
            <div class="schedule-grid">

                @foreach ($jadwal as $data)

                    <article class="schedule-card">

                        {{-- Foto lapangan --}}
                        <div class="schedule-image">

                            @if ($data->gambar)

                                {{-- Menampilkan gambar yang tersimpan di storage --}}
                                <img
                                    src="{{ asset('storage/' . $data->gambar) }}"
                                    alt="{{ $data->nama_lapangan }}"
                                >

                            @else

                                {{-- Tampilan pengganti jika lapangan belum memiliki foto --}}
                                <div class="schedule-image-placeholder">
                                    <span>COURTIFY</span>
                                    <small>SPORT CENTER</small>
                                </div>

                            @endif

                        </div>


                        {{-- Informasi lapangan --}}
                        <div class="schedule-card-body">

                            <div class="schedule-court-info">

                                <span class="schedule-category">
                                    {{ ucfirst($data->nama_jenis ?? '') }}
                                </span>

                                <h3>{{ $data->nama_lapangan }}</h3>

                                {{-- Informasi jam operasional --}}
                                <p>
                                    Jam operasional:
                                    {{ substr($data->jam_buka, 0, 5) }}
                                    -
                                    {{ substr($data->jam_tutup, 0, 5) }}
                                </p>

                                {{-- Informasi waktu mulai penggunaan lampu --}}
                                <p>
                                    Mulai lampu:
                                    {{ substr($data->jam_mulai_lampu, 0, 5) }}
                                </p>

                            </div>


                            {{-- Jadwal slot waktu setiap lapangan --}}
                            <div class="schedule-slot-section">

                                <h4>Ketersediaan Waktu</h4>

                                <div class="schedule-slot-grid">

                                    
@foreach ($data->slot_waktu as $slot)

    {{-- Slot hijau bisa diklik untuk membuka form booking --}}
    @if ($slot['tersedia'])

        <a
            href="{{ route('penyewa.booking.create', [
                'lapangan_id' => $data->id,
                'tanggal' => $tanggal,
                'jam_mulai' => $slot['jam_mulai']
            ]) }}"
            class="schedule-slot slot-available"
            title="Klik untuk memesan jam ini"
        >

            <span class="slot-time">
                {{ $slot['jam_mulai'] }} -
                {{ $slot['jam_selesai'] }}
            </span>

            <strong>Tersedia</strong>

        </a>

    @else

        {{-- Slot yang tidak tersedia tidak bisa diklik --}}
        <div class="schedule-slot
            {{ $slot['terisi'] ? 'slot-occupied' : 'slot-past' }}">

            <span class="slot-time">
                {{ $slot['jam_mulai'] }} -
                {{ $slot['jam_selesai'] }}
            </span>

            <strong>
                {{ $slot['terisi'] ? 'Terisi' : 'Lewat' }}
            </strong>

        </div>

    @endif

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
