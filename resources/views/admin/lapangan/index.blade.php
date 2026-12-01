@extends('layouts.admin')

@section('title', 'Kelola Lapangan | COURTIFY')

@section('content')

<div class="admin-dashboard">

    {{-- Header halaman kelola lapangan --}}
    <header class="admin-topbar">

        <div>
            <span class="dashboard-label">MANAJEMEN LAPANGAN</span>

            <h1>Kelola Lapangan</h1>

            <p>
                Kelola informasi dan ketersediaan lapangan
                yang dimiliki COURTIFY.
            </p>
        </div>

        {{-- Kelompok tombol navigasi pengelolaan lapangan --}}
<div class="header-actions">

    {{-- Membuka halaman pengelolaan kategori olahraga --}}
    <a href="{{ route('admin.jenis-lapangan.index') }}"
       class="btn-secondary">
        Kelola Jenis
    </a>

    {{-- Membuka halaman pengelolaan harga sewa --}}
    <a href="{{ route('admin.tarif.index') }}"
       class="btn-secondary">
        Kelola Tarif
    </a>

    {{-- Membuka form penambahan lapangan --}}
    <a href="{{ route('admin.lapangan.create') }}"
       class="btn-primary">
        + Tambah Lapangan
    </a>

</div>

</div>

    </header>


    {{-- Menampilkan pesan berhasil setelah menyimpan data --}}
    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    {{-- Menampilkan pesan ketika suatu tindakan gagal --}}
    @if (session('error'))
    <div class="error-alert">
        {{ session('error') }}
    </div>
    @endif


    {{-- Ringkasan jumlah lapangan --}}
    <section class="court-summary">

        <div>
            <span>Total Lapangan</span>
            <h2>{{ $totalLapangan }}</h2>
        </div>

        <div>
            <span>Lapangan Aktif</span>
            <h2>{{ $lapanganAktif }}</h2>
        </div>

    </section>


    {{-- Tabel daftar lapangan --}}
    <section class="court-table-section">

        <div class="table-heading">
            <div>
                <h2>Daftar Lapangan</h2>
                <p>Informasi seluruh lapangan yang terdaftar.</p>
            </div>
        </div>

        <div class="table-responsive">

            <table class="court-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Lapangan</th>
                        <th>Jenis Lapangan</th>
                        <th>Jam Operasional</th>
                        <th>Mulai Lampu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                
<tbody>

    {{-- Menampilkan seluruh data lapangan dari database --}}
    @forelse ($lapangan as $index => $data)

        <tr>

            {{-- Nomor urut lapangan --}}
            <td>
                {{ $lapangan->firstItem() + $index }}
            </td>

            {{-- Nama lapangan --}}
            <td>
                <strong>{{ $data->nama_lapangan }}</strong>
            </td>

            {{-- Jenis olahraga --}}
            <td>
                {{ ucfirst($data->nama_jenis) }}
            </td>

            {{-- Jam operasional --}}
            <td>
                {{ substr($data->jam_buka, 0, 5) }}
                -
                {{ substr($data->jam_tutup, 0, 5) }}
            </td>

            {{-- Waktu mulai penggunaan lampu --}}
            <td>
                {{ substr($data->jam_mulai_lampu, 0, 5) }}
            </td>

            {{-- Status lapangan --}}
            <td>

                @if ($data->status === 'aktif')
                    <span class="status-badge status-active">
                        Aktif
                    </span>
                @else
                    <span class="status-badge status-inactive">
                        Nonaktif
                    </span>
                @endif

            </td>

            {{-- Tombol aksi berada dalam baris yang sama --}}
            <td>
                <div class="table-actions">

                    {{-- Membuka halaman edit lapangan --}}
                    <a href="{{ route('admin.lapangan.edit', $data->id) }}"
                       class="btn-edit">
                        Edit
                    </a>

                    {{-- Form untuk menghapus lapangan --}}
                    <form
                        action="{{ route('admin.lapangan.destroy', $data->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus lapangan ini?');"
                    >

                        @csrf

                        {{-- Menggunakan metode DELETE --}}
                        @method('DELETE')

                        <button type="submit" class="btn-delete">
                            Hapus
                        </button>

                    </form>

                </div>
            </td>

        </tr>

    @empty

        {{-- Ditampilkan apabila belum ada data lapangan --}}
        <tr>
            <td colspan="7" class="empty-data">
                Belum ada data lapangan.
            </td>
        </tr>

    @endforelse

</tbody>


            </table>

        </div>

        {{-- Navigasi halaman untuk data yang lebih dari 10 --}}
        <div class="table-pagination">
            {{ $lapangan->links() }}
        </div>

    </section>

</div>

@endsection
