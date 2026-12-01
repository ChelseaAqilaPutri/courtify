@extends('layouts.admin')

@section('title', 'Edit Lapangan | COURTIFY')

@section('content')

<div class="admin-dashboard">

    {{-- Header halaman edit lapangan --}}
    <header class="admin-topbar">

        <div>
            <span class="dashboard-label">MANAJEMEN LAPANGAN</span>

            <h1>Edit Lapangan</h1>

            <p>
                Perbarui informasi dan tarif
                {{ $lapangan->nama_lapangan }}.
            </p>
        </div>

        {{-- Tombol kembali ke daftar lapangan --}}
        <a href="{{ route('admin.lapangan.index') }}"
           class="btn-secondary">
            Kembali
        </a>

    </header>


    {{-- Menampilkan seluruh pesan validasi --}}
    @if ($errors->any())

        <div class="error-alert">
            <strong>Periksa kembali data yang dimasukkan:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif


    {{-- Form untuk memperbarui data lapangan --}}
    <form
        action="{{ route('admin.lapangan.update', $lapangan->id) }}"
        method="POST"
        enctype="multipart/form-data"
        class="court-form"
    >

        {{-- Token keamanan Laravel --}}
        @csrf

        {{-- Mengubah metode POST menjadi PUT --}}
        @method('PUT')


        {{-- Informasi utama lapangan --}}
        <section class="form-card">

            <div class="form-section-heading">
                <h2>Informasi Lapangan</h2>
                <p>Perbarui identitas dan informasi operasional lapangan.</p>
            </div>

            <div class="form-grid">

                {{-- Nama lapangan --}}
                <div class="form-group">

                    <label for="nama_lapangan">Nama Lapangan</label>

                    <input
                        type="text"
                        id="nama_lapangan"
                        name="nama_lapangan"
                        value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}"
                        required
                    >

                    @error('nama_lapangan')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>


                {{-- Pilihan jenis olahraga --}}
                <div class="form-group">

                    <label for="jenis_id">Jenis Lapangan</label>

                    <select id="jenis_id" name="jenis_id" required>

                        @foreach ($jenisLapangan as $jenis)

                            <option
                                value="{{ $jenis->id }}"
                                {{ old('jenis_id', $lapangan->jenis_id) == $jenis->id ? 'selected' : '' }}
                            >
                                {{ ucfirst($jenis->nama_jenis) }}
                            </option>

                        @endforeach

                    </select>

                    @error('jenis_id')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>


                {{-- Menampilkan foto yang sudah tersimpan --}}
                @if ($lapangan->gambar)
                    <div class="form-group form-full">

                        <label>Foto Saat Ini</label>

                        <img
                            src="{{ asset('storage/' . $lapangan->gambar) }}"
                            alt="Foto {{ $lapangan->nama_lapangan }}"
                            class="current-court-image"
                        >

                    </div>
                @endif


                {{-- Upload gambar pengganti --}}
                <div class="form-group form-full">

                    <label for="gambar">Ganti Foto Lapangan</label>

                    <input
                        type="file"
                        id="gambar"
                        name="gambar"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small class="form-hint">
                        Kosongkan jika tidak ingin mengganti gambar.
                        Maksimal 2 MB.
                    </small>

                    @error('gambar')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>


                {{-- Jam buka --}}
                <div class="form-group">

                    <label for="jam_buka">Jam Buka</label>

                    <input
                        type="time"
                        id="jam_buka"
                        name="jam_buka"
                        value="{{ old('jam_buka', substr($lapangan->jam_buka, 0, 5)) }}"
                        required
                    >

                </div>


                {{-- Jam tutup --}}
                <div class="form-group">

                    <label for="jam_tutup">Jam Tutup</label>

                    <input
                        type="time"
                        id="jam_tutup"
                        name="jam_tutup"
                        value="{{ old('jam_tutup', substr($lapangan->jam_tutup, 0, 5)) }}"
                        required
                    >

                </div>


                {{-- Waktu mulai lampu --}}
                <div class="form-group">

                    <label for="jam_mulai_lampu">Mulai Penggunaan Lampu</label>

                    <input
                        type="time"
                        id="jam_mulai_lampu"
                        name="jam_mulai_lampu"
                        value="{{ old('jam_mulai_lampu', substr($lapangan->jam_mulai_lampu, 0, 5)) }}"
                        required
                    >

                </div>


                {{-- Status lapangan --}}
                <div class="form-group">

                    <label for="status">Status Lapangan</label>

                    <select id="status" name="status" required>

                        <option
                            value="aktif"
                            {{ old('status', $lapangan->status) === 'aktif' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="nonaktif"
                            {{ old('status', $lapangan->status) === 'nonaktif' ? 'selected' : '' }}
                        >
                            Nonaktif
                        </option>

                    </select>

                </div>

            </div>

        </section>


        {{-- Pengaturan empat variasi tarif --}}
        <section class="form-card">

            <div class="form-section-heading">
                <h2>Pengaturan Tarif</h2>

                <p>
                    Perbarui harga sewa berdasarkan jenis hari
                    dan penggunaan lampu.
                </p>
            </div>

            <div class="form-grid">

                {{-- Tarif weekday tanpa lampu --}}
                <div class="form-group">

                    <label for="harga_weekday_siang">
                        Weekday - Tanpa Lampu
                    </label>

                    <div class="price-input">
                        <span>Rp</span>

                        <input
                            type="number"
                            id="harga_weekday_siang"
                            name="harga_weekday_siang"
                            value="{{ old('harga_weekday_siang', $tarif->get('weekday_siang')?->harga_per_jam) }}"
                            min="1000"
                            step="1000"
                            required
                        >
                    </div>

                </div>


                {{-- Tarif weekday dengan lampu --}}
                <div class="form-group">

                    <label for="harga_weekday_malam">
                        Weekday - Dengan Lampu
                    </label>

                    <div class="price-input">
                        <span>Rp</span>

                        <input
                            type="number"
                            id="harga_weekday_malam"
                            name="harga_weekday_malam"
                            value="{{ old('harga_weekday_malam', $tarif->get('weekday_malam')?->harga_per_jam) }}"
                            min="1000"
                            step="1000"
                            required
                        >
                    </div>

                </div>


                {{-- Tarif weekend tanpa lampu --}}
                <div class="form-group">

                    <label for="harga_weekend_siang">
                        Weekend - Tanpa Lampu
                    </label>

                    <div class="price-input">
                        <span>Rp</span>

                        <input
                            type="number"
                            id="harga_weekend_siang"
                            name="harga_weekend_siang"
                            value="{{ old('harga_weekend_siang', $tarif->get('weekend_siang')?->harga_per_jam) }}"
                            min="1000"
                            step="1000"
                            required
                        >
                    </div>

                </div>


                {{-- Tarif weekend dengan lampu --}}
                <div class="form-group">

                    <label for="harga_weekend_malam">
                        Weekend - Dengan Lampu
                    </label>

                    <div class="price-input">
                        <span>Rp</span>

                        <input
                            type="number"
                            id="harga_weekend_malam"
                            name="harga_weekend_malam"
                            value="{{ old('harga_weekend_malam', $tarif->get('weekend_malam')?->harga_per_jam) }}"
                            min="1000"
                            step="1000"
                            required
                        >
                    </div>

                </div>

            </div>

            <div class="tariff-information">
                Tarif tanpa lampu berlaku sebelum jam mulai penggunaan lampu.
                Tarif dengan lampu berlaku mulai dari jam tersebut.
            </div>

        </section>


        {{-- Tombol pembatalan dan penyimpanan --}}
        <div class="form-actions">

            <a href="{{ route('admin.lapangan.index') }}"
               class="btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn-primary">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection
