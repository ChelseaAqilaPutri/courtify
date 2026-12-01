@extends('layouts.admin')

@section('title', 'Kelola Pengguna | COURTIFY')

@section('content')

<div class="admin-dashboard">

    {{-- Header halaman pengelolaan pengguna --}}
    <header class="admin-topbar">

        <div>
            <span class="dashboard-label">MANAJEMEN PENGGUNA</span>

            <h1>Kelola Pengguna</h1>

            <p>
                Kelola akun penyewa, petugas, dan administrator COURTIFY.
            </p>
        </div>

        {{-- Tombol untuk menambahkan akun baru --}}
        <a href="{{ route('admin.pengguna.create') }}"
           class="btn-primary">
            + Tambah Pengguna
        </a>

    </header>


    {{-- Menampilkan pesan berhasil --}}
    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    {{-- Menampilkan pesan kesalahan --}}
    @if (session('error'))
        <div class="error-alert">
            {{ session('error') }}
        </div>
    @endif


    {{-- Ringkasan jumlah pengguna berdasarkan role --}}
    <section class="user-summary">

        <div>
            <span>Total Pengguna</span>
            <h2>{{ $totalPengguna }}</h2>
        </div>

        <div>
            <span>Penyewa</span>
            <h2>{{ $jumlahPenyewa }}</h2>
        </div>

        <div>
            <span>Petugas</span>
            <h2>{{ $jumlahPetugas }}</h2>
        </div>

        <div>
            <span>Admin</span>
            <h2>{{ $jumlahAdmin }}</h2>
        </div>

    </section>


    {{-- Tabel daftar pengguna --}}
    <section class="court-table-section">

        <div class="table-heading">
            <div>
                <h2>Daftar Pengguna</h2>
                <p>Informasi seluruh akun yang terdaftar di COURTIFY.</p>
            </div>
        </div>

        <div class="table-responsive">

            <table class="court-table user-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengguna</th>
                        <th>Username</th>
                        <th>Nomor HP</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Menampilkan pengguna satu per satu --}}
                    @forelse ($pengguna as $index => $data)

                        <tr>

                            <td>
                                {{ $pengguna->firstItem() + $index }}
                            </td>

                            <td>
                                <strong>{{ $data->nama }}</strong>
                            </td>

                            <td>
                                {{ $data->username }}
                            </td>

                            <td>
                                {{ $data->no_hp ?? '-' }}
                            </td>

                            {{-- Label role berdasarkan jenis akun --}}
                            <td>
                                <span class="role-badge role-{{ $data->role }}">
                                    {{ ucfirst($data->role) }}
                                </span>
                            </td>

                            {{-- Tombol edit dan hapus --}}
                            <td>

                                <div class="table-actions">

                                    <a href="{{ route('admin.pengguna.edit', $data->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.pengguna.destroy', $data->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus akun ini?');"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        {{-- Ditampilkan jika tidak ada pengguna --}}
                        <tr>
                            <td colspan="6" class="empty-data">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Navigasi halaman pengguna --}}
        <div class="table-pagination">
            {{ $pengguna->links() }}
        </div>

    </section>

</div>

@endsection
