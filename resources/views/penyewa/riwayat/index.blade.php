@extends('layouts.penyewa')

@section('title', 'Riwayat Booking | COURTIFY')

@section('content')

<div class="tenant-dashboard">

    {{-- Header halaman riwayat booking --}}
    <header class="tenant-topbar">

        <div>
            <span class="tenant-label">BOOKING HISTORY</span>

            <h1>Riwayat Booking</h1>

            <p>
                Lihat dan pantau seluruh transaksi penyewaan lapanganmu.
            </p>
        </div>

        {{-- Tombol untuk kembali melihat jadwal --}}
        <a href="{{ route('penyewa.jadwal.index') }}"
           class="btn-secondary">
            Cari Lapangan
        </a>

    </header>


    {{-- Ringkasan jumlah transaksi --}}
    <section class="history-summary">

        <div>
            <span>Total Booking</span>
            <h2>{{ $totalBooking }}</h2>
        </div>

        <div>
            <span>Menunggu Pembayaran</span>
            <h2>{{ $menunggu }}</h2>
        </div>

        <div>
            <span>Booking Selesai</span>
            <h2>{{ $selesai }}</h2>
        </div>

    </section>


    {{-- Panel daftar riwayat --}}
    <section class="history-card">

        <div class="history-heading">
            <div>
                <h2>Daftar Pemesanan</h2>

                <p>
                    Seluruh transaksi yang pernah kamu buat.
                </p>
            </div>
        </div>


        <div class="table-responsive">

            <table class="court-table history-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Booking</th>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Menampilkan booking yang dimiliki penyewa --}}
                    @forelse ($booking as $index => $data)

                        <tr>

                            {{-- Nomor urut booking --}}
                            <td>
                                {{ $booking->firstItem() + $index }}
                            </td>

                            {{-- Kode transaksi --}}
                            <td>
                                <strong>{{ $data->kode_booking }}</strong>
                            </td>

                            {{-- Nama lapangan --}}
                            <td>
                                {{ $data->nama_lapangan }}
                            </td>

                            {{-- Tanggal penyewaan --}}
                            <td>
                                {{ \Carbon\Carbon::parse($data->tanggal)->format('d/m/Y') }}
                            </td>

                            {{-- Waktu penyewaan --}}
                            <td>
                                {{ substr($data->jam_mulai, 0, 5) }}
                                -
                                {{ substr($data->jam_selesai, 0, 5) }}
                            </td>

                            {{-- Total biaya --}}
                            <td>
                                Rp{{ number_format((float) $data->total_biaya, 0, ',', '.') }}
                            </td>

                            {{-- Status transaksi --}}
                            <td>

                                <span class="booking-status status-{{ $data->status }}">
                                    {{ str_replace('_', ' ', ucfirst($data->status)) }}
                                </span>

                            </td>

                            {{-- Tombol melihat detail --}}
                            <td>

                                <a
                                    href="{{ route('penyewa.booking.show', $data->id) }}"
                                    class="btn-edit"
                                >
                                    Detail
                                </a>

                            </td>

                        </tr>

                    @empty

                        {{-- Ditampilkan jika belum ada transaksi --}}
                        <tr>
                            <td colspan="8" class="empty-data">

                                <strong>Belum Ada Riwayat Booking</strong>

                                <p>
                                    Kamu belum pernah melakukan pemesanan lapangan.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Navigasi halaman riwayat --}}
        <div class="table-pagination">
            {{ $booking->links() }}
        </div>

    </section>

</div>

@endsection

