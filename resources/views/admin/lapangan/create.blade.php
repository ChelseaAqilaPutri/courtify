@extends('layouts.admin')

@section('title', 'Tambah Lapangan | COURTIFY')

@section('content')

<div class="admin-dashboard">

    {{-- Header halaman tambah lapangan --}}
    <header class="admin-topbar">

        <div>
            <span class="dashboard-label">MANAJEMEN LAPANGAN</span>

            <h1>Tambah Lapangan</h1>

            <p>
                Masukkan informasi lapangan dan tentukan tarif sewanya.
            </p>
        </div>

        {{-- Tombol untuk kembali ke daftar lapangan --}}
        <a href="{{ route('admin.lapangan.index') }}"
           class="btn-secondary">
            Kembali
        </a>

    </header>


    {{-- Form untuk menyimpan lapangan baru --}}
    <form action="{{ route('admin.lapangan.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="court-form">

        {{-- Token keamanan Laravel --}}
        @csrf

        {{-- Bagian informasi utama lapangan --}}
        <section class="form-card">

            <div class="form-section-heading">
                <h2>Informasi Lapangan</h2>
                <p>Lengkapi identitas dan informasi operasional lapangan.</p>
            </div>

            <div class="form-grid">

                {{-- Nama lapangan --}}
                <div class="form-group">

                    <label for="nama_lapangan">Nama Lapangan</label>

                    <input
                        type="text"
                        id="nama_lapangan"
                        name="nama_lapangan"
                        value="{{ old('nama_lapangan') }}"
                        placeholder="Contoh: Futsal B"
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

                        <option value="">Pilih jenis lapangan</option>

                        {{-- Mengambil pilihan jenis dari database --}}
                        @foreach ($jenisLapangan as $jenis)

                            <option
                                value="{{ $jenis->id }}"
                                {{ old('jenis_id') == $jenis->id ? 'selected' : '' }}
                            >
                                {{ ucfirst($jenis->nama_jenis) }}
                            </option>

                        @endforeach

                    </select>

                    @error('jenis_id')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>


                {{-- Upload foto lapangan --}}
                <div class="form-group form-full">

                    <label for="gambar">Foto Lapangan</label>

                    <input
                        type="file"
                        id="gambar"
                        name="gambar"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small class="form-hint">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>

                    @error('gambar')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>


                {{-- Jam mulai operasional --}}
                <div class="form-group">

                    <label for="jam_buka">Jam Buka</label>

                    <input
                        type="time"
                        id="jam_buka"
                        name="jam_buka"
                        value="{{ old('jam_buka', '08:00') }}"
                        required
                    >

                    @error('jam_buka')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>


                {{-- Jam selesai operasional --}}
                <div class="form-group">

                    <label for="jam_tutup">Jam Tutup</label>

                    <input
                        type="time"
                        id="jam_tutup"
                        name="jam_tutup"
                        value="{{ old('jam_tutup', '22:00') }}"
                        required
                    >

                    @error('jam_tutup')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>


                {{-- Waktu mulai penggunaan lampu --}}
                <div class="form-group">

                    <label for="jam_mulai_lampu">Mulai Penggunaan Lampu</label>

                    <input
                        type="time"
                        id="jam_mulai_lampu"
                        name="jam_mulai_lampu"
                        value="{{ old('jam_mulai_lampu', '17:00') }}"
                        required
                    >

                    @error('jam_mulai_lampu')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>


                {{-- Status ketersediaan lapangan --}}
                <div class="form-group">

                    <label for="status">Status Lapangan</label>

                    <select id="status" name="status" required>

                        <option value="aktif"
                            {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="nonaktif"
                            {{ old('status') === 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                    </select>

                    @error('status')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>

            </div>

        </section>


        {{-- Bagian pengaturan tarif lapangan --}}
        <section class="form-card">

            <div class="form-section-heading">
                <h2>Pengaturan Tarif</h2>

                <p>
                    Tentukan harga sewa per jam berdasarkan jenis hari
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
                            value="{{ old('harga_weekday_siang') }}"
                            placeholder="100000"
                            min="1000"
                            step="1000"
                            required
                        >
                    </div>

                    @error('harga_weekday_siang')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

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
                            value="{{ old('harga_weekday_malam') }}"
                            placeholder="120000"
                            min="1000"
                            step="1000"
                            required
                        >
                    </div>

                    @error('harga_weekday_malam')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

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
                            value="{{ old('harga_weekend_siang') }}"
                            placeholder="130000"
                            min="1000"
                            step="1000"
                            required
                        >
                    </div>

                    @error('harga_weekend_siang')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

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
                            value="{{ old('harga_weekend_malam') }}"
                            placeholder="150000"
                            min="1000"
                            step="1000"
                            required
                        >
                    </div>

                    @error('harga_weekend_malam')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>

            </div>

            {{-- Keterangan aturan penghitungan tarif --}}
            <div class="tariff-information">
                Tarif tanpa lampu berlaku sebelum jam mulai penggunaan lampu.
                Tarif dengan lampu berlaku mulai dari jam tersebut.
            </div>

        </section>


        {{-- Tombol untuk menyimpan data lapangan --}}
        <div class="form-actions">

            <a href="{{ route('admin.lapangan.index') }}"
               class="btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn-primary">
                Simpan Lapangan
            </button>

        </div>

    </form>

</div>

@endsection
