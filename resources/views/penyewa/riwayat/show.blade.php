@extends('layouts.penyewa')

@section('title', 'Detail Booking | COURTIFY')

@section('content')

<div class="tenant-dashboard">

    {{-- Header halaman detail transaksi --}}
    <header class="tenant-topbar no-print">

        <div>
            <span class="tenant-label">BOOKING DETAILS</span>

            <h1>Detail Booking</h1>

            <p>
                Informasi lengkap transaksi penyewaan lapangan.
            </p>
        </div>

        {{-- Kembali ke daftar riwayat --}}
        <a href="{{ route('penyewa.riwayat.index') }}"
           class="btn-secondary">
            Kembali
        </a>

    </header>


    {{-- Pesan berhasil --}}
    @if (session('success'))
        <div class="success-message no-print">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan kesalahan --}}
    @if (session('error'))
        <div class="error-alert no-print">
            {{ session('error') }}
        </div>
    @endif


    {{-- Kartu bukti booking --}}
    <section class="booking-receipt">

        {{-- Identitas COURTIFY --}}
        <div class="receipt-header">

            <div>
                <span class="tenant-label">COURTIFY SPORT CENTER</span>

                <h2>Bukti Pemesanan Lapangan</h2>

                <p>Book Your Court, Play Your Best.</p>
            </div>

            {{-- Nomor transaksi --}}
            <div class="receipt-code">

                <span>KODE BOOKING</span>

                <strong>{{ $booking->kode_booking }}</strong>

            </div>

        </div>


        <div class="receipt-divider"></div>


        {{-- Informasi penyewa --}}
        <div class="receipt-section">

            <h3>Informasi Penyewa</h3>

            <div class="receipt-grid">

                <div>
                    <span>Nama Penyewa</span>
                    <strong>{{ auth()->user()->nama }}</strong>
                </div>

                <div>
                    <span>Username</span>
                    <strong>{{ auth()->user()->username }}</strong>
                </div>

            </div>

        </div>


        <div class="receipt-divider"></div>


        {{-- Informasi lapangan --}}
        <div class="receipt-section">

            <h3>Informasi Lapangan</h3>

            <div class="receipt-grid">

                <div>
                    <span>Nama Lapangan</span>
                    <strong>{{ $booking->nama_lapangan }}</strong>
                </div>

                <div>
                    <span>Jenis Lapangan</span>
                    <strong>{{ ucfirst($booking->nama_jenis) }}</strong>
                </div>

                <div>
                    <span>Tanggal Booking</span>
                    <strong>
                        {{ \Carbon\Carbon::parse($booking->tanggal)->format('d/m/Y') }}
                    </strong>
                </div>

                <div>
                    <span>Waktu Penyewaan</span>
                    <strong>
                        {{ substr($booking->jam_mulai, 0, 5) }}
                        -
                        {{ substr($booking->jam_selesai, 0, 5) }}
                    </strong>
                </div>

                <div>
                    <span>Durasi Penyewaan</span>
                    <strong>{{ $booking->durasi_jam }} Jam</strong>
                </div>

                <div>
                    <span>Tanggal Pemesanan</span>
                    <strong>
                        {{ \Carbon\Carbon::parse($booking->created_at)->format('d/m/Y H:i') }}
                    </strong>
                </div>

            </div>

        </div>


        <div class="receipt-divider"></div>


        {{-- Informasi biaya dan status transaksi --}}
        <div class="receipt-payment">

            <div>
                <span>Total Biaya</span>

                <strong class="receipt-total">
                    Rp{{ number_format((float) $booking->total_biaya, 0, ',', '.') }}
                </strong>
            </div>

            <div>
                <span>Status Booking</span>

                <strong class="booking-status status-{{ $booking->status }}">
                    {{ str_replace('_', ' ', ucfirst($booking->status)) }}
                </strong>
            </div>

        </div>


        {{-- Catatan mengenai bukti transaksi --}}
        <div class="receipt-note">

            <p>
                Bukti pemesanan ini merupakan informasi transaksi
                dari sistem COURTIFY Sport Center.
            </p>

        </div>

    </section>


    {{-- Tombol tindakan di luar bukti transaksi --}}
    <div class="receipt-actions no-print">

        {{-- Tombol mencetak bukti booking melalui browser --}}
        <button
            type="button"
            class="btn-primary"
            onclick="window.print()"
        >
            Cetak Bukti Booking
        </button>

        {{-- Tombol pembatalan hanya untuk status menunggu pembayaran --}}
        @if ($booking->status === 'menunggu_pembayaran')

            <form
                action="{{ route('penyewa.booking.cancel', $booking->id) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin membatalkan booking ini?');"
            >

                @csrf

                <button type="submit" class="btn-delete">
                    Batalkan Booking
                </button>

            </form>

        @endif

    </div>

</div>

@endsection
