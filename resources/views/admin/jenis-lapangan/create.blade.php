{{-- Menggunakan layout utama khusus admin --}}
@extends('layouts.admin')

@section('title', 'Tambah Jenis Lapangan | COURTIFY')

@section('content')

<div class="admin-dashboard">

    {{-- Header form tambah jenis lapangan --}}
    <header class="admin-topbar">

        <div>
            <span class="dashboard-label">MANAJEMEN LAPANGAN</span>

            <h1>Tambah Jenis Lapangan</h1>

            <p>
                Tambahkan kategori olahraga baru ke COURTIFY.
            </p>
        </div>

        {{-- Tombol kembali ke daftar jenis --}}
        <a href="{{ route('admin.jenis-lapangan.index') }}"
           class="btn-secondary">
            Kembali
        </a>

    </header>


    {{-- Form untuk menyimpan jenis lapangan --}}
    <section class="form-card">

        <div class="form-section-heading">

            <h2>Informasi Jenis Lapangan</h2>

            <p>
                Masukkan nama kategori olahraga yang ingin ditambahkan.
            </p>

        </div>

        <form
            action="{{ route('admin.jenis-lapangan.store') }}"
            method="POST"
            class="court-form"
        >

            @csrf

            {{-- Input nama jenis lapangan --}}
            <div class="form-group">

                <label for="nama_jenis">Nama Jenis Lapangan</label>

                <input
                    type="text"
                    id="nama_jenis"
                    name="nama_jenis"
                    value="{{ old('nama_jenis') }}"
                    placeholder="Contoh: Basket"
                    maxlength="50"
                    required
                >

                {{-- Menampilkan kesalahan validasi nama --}}
                @error('nama_jenis')
                    <small class="error-message">{{ $message }}</small>
                @enderror

            </div>

            {{-- Tombol tindakan form --}}
            <div class="form-actions">

                <a href="{{ route('admin.jenis-lapangan.index') }}"
                   class="btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn-primary">
                    Simpan Jenis
                </button>

            </div>

        </form>

    </section>

</div>

@endsection
