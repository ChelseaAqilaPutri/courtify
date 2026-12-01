@extends('layouts.petugas')

@section('title', 'Kelola Booking | COURTIFY')

@section('content')

<div class="staff-dashboard">

    {{-- Header halaman kelola booking --}}
    <header class="staff-topbar">

        <div>
            <span class="staff-label">BOOKING MANAGEMENT</span>

            <h1>Kelola Booking</h1>

            <p>
                Pantau dan kelola seluruh transaksi penyewaan lapangan.
            </p>
        </div>

       {{-- Membuka halaman formulir booking petugas --}}
       <a
         href="{{ route('petugas.booking.create') }}"
         class="btn-primary"
        >
         + Buat Booking
        </a>
    </header>


    {{-- Pesan berhasil --}}
    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan kesalahan --}}
    @if (session('error'))
        <div class="error-alert">
            {{ session('error') }}
        </div>
    @endif


    {{-- Ringkasan transaksi --}}
    <section class="staff-statistics">

        <article class="staff-stat-card">
            <div class="staff-stat-header">
                <span>Total Booking</span>
                <span class="staff-stat-icon">BK</span>
            </div>

            <h2>{{ $totalBooking }}</h2>
            <p>Seluruh transaksi</p>
        </article>

        <article class="staff-stat-card">
            <div class="staff-stat-header">
                <span>Menunggu Pembayaran</span>
                <span class="staff-stat-icon">MP</span>
            </div>

            <h2>{{ $menunggu }}</h2>
            <p>Perlu konfirmasi</p>
        </article>

        <article class="staff-stat-card">
            <div class="staff-stat-header">
                <span>Sudah Dibayar</span>
                <span class="staff-stat-icon">BY</span>
            </div>

            <h2>{{ $dibayar }}</h2>
            <p>Pembayaran terkonfirmasi</p>
        </article>

        <article class="staff-stat-card">
            <div class="staff-stat-header">
                <span>Dibatalkan</span>
                <span class="staff-stat-icon">BT</span>
            </div>

            <h2>{{ $dibatalkan }}</h2>
            <p>Transaksi dibatalkan</p>
        </article>

    </section>


    {{-- Filter daftar booking berdasarkan status --}}
    <section class="staff-booking-section">

        <div class="staff-section-heading">
            <div>
                <h2>Daftar Transaksi</h2>
                <p>Seluruh pemesanan yang masuk ke sistem COURTIFY.</p>
            </div>
        </div>


        {{-- Form filter status booking --}}
        <form
            action="{{ route('petugas.booking.index') }}"
            method="GET"
            class="booking-filter"
        >

            <label for="status">Filter Status</label>

            <select id="status" name="status">

                <option value="">Semua Status</option>

                <option value="menunggu_pembayaran"
                    {{ request('status') === 'menunggu_pembayaran' ? 'selected' : '' }}>
                    Menunggu Pembayaran
                </option>

                <option value="dibayar"
                    {{ request('status') === 'dibayar' ? 'selected' : '' }}>
                    Dibayar
                </option>

                <option value="selesai"
                    {{ request('status') === 'selesai' ? 'selected' : '' }}>
                    Selesai
                </option>

                <option value="dibatalkan"
                    {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>
                    Dibatalkan
                </option>

            </select>

            <button type="submit" class="tenant-button">
                Terapkan
            </button>

            {{-- Menghapus filter dan menampilkan semua booking --}}
            <a href="{{ route('petugas.booking.index') }}"
               class="btn-secondary">
                Reset
            </a>

        </form>


        {{-- Tabel transaksi --}}
        <div class="table-responsive">

            <table class="court-table staff-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Booking</th>
                        <th>Penyewa</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Menampilkan booking dari database --}}
                    @forelse ($booking as $index => $data)

                        <tr>

                            <td>
                                {{ $booking->firstItem() + $index }}
                            </td>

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

                            {{-- Menampilkan status transaksi --}}
                            <td>
                                <span class="booking-status status-{{ $data->status }}">
                                    {{ str_replace('_', ' ', ucfirst($data->status)) }}
                                </span>
                            </td>

                           
{{-- Kolom tindakan berdasarkan status booking --}}
<td class="action-cell">

    {{-- Pembungkus tombol aksi --}}
    <div class="staff-action-buttons">

        {{-- Booking yang masih menunggu pembayaran --}}
        @if ($data->status === 'menunggu_pembayaran')

            {{-- Tombol konfirmasi pembayaran --}}
            <form
                action="{{ route('petugas.booking.confirm', $data->id) }}"
                method="POST"
                onsubmit="return confirm('Konfirmasi pembayaran booking ini?');"
            >
                @csrf

                <button type="submit" class="btn-confirm">
                    Konfirmasi
                </button>
            </form>

            {{-- Tombol pembatalan booking --}}
            <form
                action="{{ route('petugas.booking.cancel', $data->id) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin membatalkan booking ini?');"
            >
                @csrf

                <button type="submit" class="btn-delete">
                    Batalkan
                </button>
            </form>

        {{-- Booking yang sudah dibayar --}}
        @elseif ($data->status === 'dibayar')

            {{-- Tombol menyelesaikan booking --}}
            <form
                action="{{ route('petugas.booking.complete', $data->id) }}"
                method="POST"
                onsubmit="return confirm('Tandai booking ini sudah selesai?');"
            >
                @csrf

                <button type="submit" class="btn-confirm">
                    Selesai
                </button>
            </form>

            {{-- Tombol membatalkan booking --}}
            <form
                action="{{ route('petugas.booking.cancel', $data->id) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin membatalkan booking ini?');"
            >
                @csrf

                <button type="submit" class="btn-delete">
                    Batalkan
                </button>
            </form>

        {{-- Booking yang sudah selesai --}}
        @elseif ($data->status === 'selesai')

            <span class="no-action">Selesai</span>

        {{-- Booking yang sudah dibatalkan --}}
        @elseif ($data->status === 'dibatalkan')

            <span class="no-action">Tidak ada aksi</span>

        @endif

    </div>

</td>


                        </tr>

                    @empty

                        {{-- Ditampilkan jika data booking kosong --}}
                        <tr>
                            <td colspan="9" class="empty-data">
                                Tidak ada transaksi booking.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Navigasi halaman tabel --}}
        <div class="table-pagination">
            {{ $booking->links() }}
        </div>

    </section>

</div>

@endsection
