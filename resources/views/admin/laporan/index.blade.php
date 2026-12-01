{{-- Menggunakan layout khusus admin --}}
@extends('layouts.admin')

@section('title', 'Laporan Pendapatan | COURTIFY')

@section('content')

<div class="admin-dashboard">

    {{-- Header halaman laporan pendapatan --}}
    <header class="admin-topbar">

        <div>
            <span class="dashboard-label">FINANCIAL REPORT</span>

            <h1>Laporan Pendapatan</h1>

            <p>
                Pantau pendapatan dan aktivitas transaksi COURTIFY.
            </p>
        </div>

        {{-- Tombol ekspor laporan ke file CSV yang dapat dibuka di Excel --}}
        <a
            href="{{ route('admin.laporan.export', [
                'start_date' => $startDate,
                'end_date' => $endDate
            ]) }}"
            class="btn-primary"
        >
            Ekspor Excel (.csv)
        </a>

    </header>


    {{-- Pesan kesalahan validasi tanggal --}}
    @if ($errors->any())

        <div class="error-alert">

            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach

        </div>

    @endif


    {{-- Filter rentang tanggal laporan --}}
    <section class="report-filter-card">

        <form
            action="{{ route('admin.laporan.index') }}"
            method="GET"
            class="report-filter-form"
        >

            <div class="report-filter-heading">

                <h2>Filter Laporan</h2>

                <p>
                    Tentukan periode laporan pendapatan yang ingin dilihat.
                </p>

            </div>

            <div class="report-date-fields">

                {{-- Tanggal awal laporan --}}
                <div class="report-date-group">

                    <label for="start_date">Tanggal Awal</label>

                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        value="{{ $startDate }}"
                        required
                    >

                </div>

                {{-- Tanggal akhir laporan --}}
                <div class="report-date-group">

                    <label for="end_date">Tanggal Akhir</label>

                    <input
                        type="date"
                        id="end_date"
                        name="end_date"
                        value="{{ $endDate }}"
                        min="{{ $startDate }}"
                        required
                    >

                </div>

                {{-- Tombol menerapkan filter --}}
                <button type="submit" class="btn-primary">
                    Tampilkan Laporan
                </button>

                {{-- Kembali ke periode awal --}}
                <a
                    href="{{ route('admin.laporan.index') }}"
                    class="btn-secondary"
                >
                    Reset
                </a>

            </div>

        </form>

    </section>


    {{-- Menampilkan periode laporan yang sedang aktif --}}
    <div class="report-period">

        Periode laporan:

        <strong>
            {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
            -
            {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
        </strong>

    </div>


    {{-- Ringkasan pendapatan --}}
    <section class="revenue-summary">

        {{-- Total pendapatan pada periode terpilih --}}
        <article class="revenue-card revenue-main-card">

            <span>Total Pendapatan</span>

            <h2>
                Rp{{ number_format((float) $totalPendapatan, 0, ',', '.') }}
            </h2>

            <p>Pendapatan dari transaksi dibayar dan selesai</p>

            <span class="revenue-card-icon">RP</span>

        </article>


        {{-- Jumlah seluruh transaksi yang menghasilkan pendapatan --}}
        <article class="revenue-card">

            <span>Total Transaksi</span>

            <h2>{{ $jumlahTransaksi }}</h2>

            <p>Transaksi dalam periode laporan</p>

        </article>


        {{-- Jumlah pembayaran yang telah dikonfirmasi --}}
        <article class="revenue-card">

            <span>Sudah Dibayar</span>

            <h2>{{ $jumlahDibayar }}</h2>

            <p>Booking dengan status dibayar</p>

        </article>


        {{-- Jumlah penyewaan yang telah selesai --}}
        <article class="revenue-card">

            <span>Booking Selesai</span>

            <h2>{{ $jumlahSelesai }}</h2>

            <p>Penyewaan yang telah diselesaikan</p>

        </article>

    </section>


    {{-- Grafik pendapatan setiap lapangan --}}
    <section class="report-panel">

        <div class="report-panel-heading">

            <div>
                <h2>Pendapatan per Lapangan</h2>

                <p>
                    Perbandingan pendapatan setiap lapangan
                    berdasarkan periode yang dipilih.
                </p>
            </div>

        </div>


        {{-- Menampilkan grafik batang sederhana --}}
        <div class="revenue-chart">

            @forelse ($pendapatanLapangan as $data)

                <div class="revenue-chart-row">

                    {{-- Nama lapangan dan jenis olahraga --}}
                    <div class="revenue-chart-info">

                        <div>
                            <strong>{{ $data->nama_lapangan }}</strong>

                            <small>
                                {{ ucfirst($data->nama_jenis ?? 'Lapangan') }}
                            </small>
                        </div>

                        <strong>
                            Rp{{ number_format((float) $data->total_pendapatan, 0, ',', '.') }}
                        </strong>

                    </div>


                    {{-- Panjang batang mengikuti nilai pendapatan --}}
                    <div class="revenue-bar-background">

                        <div
                            class="revenue-bar"
                            style="width: {{ ((float) $data->total_pendapatan / $maxPendapatan) * 100 }}%;"
                        ></div>

                    </div>

                    {{-- Jumlah booking per lapangan --}}
                    <small class="revenue-booking-count">
                        {{ $data->jumlah_booking }} transaksi
                    </small>

                </div>

            @empty

                <div class="empty-data">
                    Belum ada data pendapatan.
                </div>

            @endforelse

        </div>

    </section>


    {{-- Rincian transaksi terbaru --}}
    <section class="report-panel">

        <div class="report-panel-heading">

            <div>
                <h2>Rincian Transaksi</h2>

                <p>
                    Sepuluh transaksi terbaru yang menghasilkan pendapatan.
                </p>
            </div>

            <span class="report-total-label">
                {{ $jumlahTransaksi }} Transaksi
            </span>

        </div>


        {{-- Tabel rincian transaksi --}}
        <div class="table-responsive">

            <table class="court-table report-table">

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
                    </tr>
                </thead>

                <tbody>

                    {{-- Menampilkan maksimal sepuluh transaksi --}}
                    @forelse ($transaksiTerbaru as $index => $data)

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

                            {{-- Status transaksi --}}
                            <td>

                                @if ($data->status === 'dibayar')

                                    <span class="report-status report-paid">
                                        Dibayar
                                    </span>

                                @else

                                    <span class="report-status report-completed">
                                        Selesai
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        {{-- Ditampilkan apabila belum ada transaksi berpendapatan --}}
                        <tr>
                            <td colspan="8" class="empty-data">
                                Belum ada transaksi yang menghasilkan pendapatan
                                pada periode ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    {{-- Catatan aturan perhitungan pendapatan --}}
    <div class="report-note">

        <strong>Catatan laporan:</strong>

        Pendapatan dihitung dari transaksi dengan status
        <strong>dibayar</strong> dan <strong>selesai</strong>.

        Booking yang masih menunggu pembayaran atau sudah dibatalkan
        tidak dimasukkan dalam total pendapatan.

    </div>

</div>

@endsection
