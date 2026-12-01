
{{-- Menggunakan layout utama khusus admin --}}
@extends('layouts.admin')

@section('title', 'Edit Jenis Lapangan | COURTIFY')

@section('content')

<div class="admin-dashboard">

    {{-- Header halaman edit jenis --}}
    <header class="admin-topbar">

        <div>
            <span class="dashboard-label">MANAJEMEN LAPANGAN</span>

            <h1>Edit Jenis Lapangan</h1>

            <p>
                Perbarui nama kategori {{ $jenis->nama_jenis }}.
            </p>
        </div>

        {{-- Tombol kembali ke daftar jenis --}}
        <a href="{{ route('admin.jenis-lapangan.index') }}"
           class="btn-secondary">
            Kembali
        </a>

    </header>


    {{-- Form memperbarui nama jenis lapangan --}}
    <section class="form-card">

        <div class="form-section-heading">

            <h2>Informasi Jenis Lapangan</h2>

            <p>
                Ubah nama kategori sesuai kebutuhan.
            </p>

        </div>

        <form
            action="{{ route('admin.jenis-lapangan.update', $jenis->id) }}"
            method="POST"
            class="court-form"
        >

            @csrf

            @method('PUT')

            {{-- Input nama kategori saat ini --}}
            <div class="form-group">

                <label for="nama_jenis">Nama Jenis Lapangan</label>

                <input
                    type="text"
                    id="nama_jenis"
                    name="nama_jenis"
                    value="{{ old('nama_jenis', $jenis->nama_jenis) }}"
                    maxlength="50"
                    required
                >

                {{-- Menampilkan pesan jika nama tidak valid --}}
                @error('nama_jenis')
                    <small class="error-message">{{ $message }}</small>
                @enderror

            </div>

            {{-- Tombol simpan perubahan --}}
            <div class="form-actions">

                <a href="{{ route('admin.jenis-lapangan.index') }}"
                   class="btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn-primary">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </section>

</div>

@endsection

