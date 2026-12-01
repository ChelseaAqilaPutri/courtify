{{-- Menggunakan layout utama khusus admin --}}
@extends('layouts.admin')

{{-- Mengatur judul tab browser --}}
@section('title', 'Jenis Lapangan | COURTIFY')

@section('content')

<div class="admin-dashboard">

    {{-- Header halaman jenis lapangan --}}
    <header class="admin-topbar">

        <div>

            <span class="dashboard-label">MANAJEMEN LAPANGAN</span>

            <h1>Jenis Lapangan</h1>

            <p>
                Kelola kategori olahraga yang tersedia di COURTIFY.
            </p>

        </div>

        {{-- Tombol untuk menambahkan kategori baru --}}
        <a href="{{ route('admin.jenis-lapangan.create') }}"
           class="btn-primary">
            + Tambah Jenis
        </a>

    </header>


    {{-- Menampilkan pesan berhasil --}}
    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    {{-- Menampilkan pesan gagal --}}
    @if (session('error'))
        <div class="error-alert">
            {{ session('error') }}
        </div>
    @endif


    {{-- Ringkasan jumlah jenis lapangan --}}
    <section class="court-summary">

        <div>
            <span>Total Jenis Lapangan</span>
            <h2>{{ $totalJenis }}</h2>
        </div>

    </section>


    {{-- Tabel daftar jenis lapangan --}}
    <section class="court-table-section">

        <div class="table-heading">

            <div>
                <h2>Daftar Jenis Lapangan</h2>

                <p>
                    Daftar kategori olahraga yang dapat digunakan
                    untuk setiap lapangan.
                </p>
            </div>

        </div>

        <div class="table-responsive">

            <table class="court-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Jenis</th>
                        <th>Jumlah Lapangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Menampilkan jenis lapangan dari database --}}
                    @forelse ($jenisLapangan as $index => $jenis)

                        <tr>

                            {{-- Nomor urut data --}}
                            <td>
                                {{ $jenisLapangan->firstItem() + $index }}
                            </td>

                            {{-- Nama kategori olahraga --}}
                            <td>
                                <strong>
                                    {{ ucfirst($jenis->nama_jenis) }}
                                </strong>
                            </td>

                            {{-- Jumlah lapangan yang memakai kategori ini --}}
                            <td>
                                {{ $jenis->jumlah_lapangan }} lapangan
                            </td>

                            {{-- Tombol untuk mengubah dan menghapus kategori --}}
                            <td>

                                <div class="table-actions">

                                    {{-- Membuka form edit jenis lapangan --}}
                                    <a href="{{ route('admin.jenis-lapangan.edit', $jenis->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    {{-- Kategori hanya bisa dihapus jika tidak digunakan --}}
                                    @if ($jenis->jumlah_lapangan == 0)

                                        <form
                                            action="{{ route('admin.jenis-lapangan.destroy', $jenis->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus jenis lapangan ini?');"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>

                                        </form>

                                    @else

                                        {{-- Menjelaskan mengapa kategori tidak dapat dihapus --}}
                                        <span class="category-used">
                                            Sedang digunakan
                                        </span>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        {{-- Ditampilkan jika belum ada kategori --}}
                        <tr>
                            <td colspan="4" class="empty-data">
                                Belum ada jenis lapangan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Navigasi halaman jika kategori lebih dari 10 --}}
        <div class="table-pagination">
            {{ $jenisLapangan->links() }}
        </div>

    </section>


    {{-- Tombol kembali ke halaman daftar lapangan --}}
    <div class="form-actions">

        <a href="{{ route('admin.lapangan.index') }}"
           class="btn-secondary">
            Kembali ke Kelola Lapangan
        </a>

    </div>

</div>

@endsection

