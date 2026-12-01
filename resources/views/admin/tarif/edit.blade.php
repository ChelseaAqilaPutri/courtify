@extends('layouts.admin')

@section('title', 'Edit Tarif | COURTIFY')

@section('content')

<div class="admin-dashboard">

    {{-- Header halaman edit tarif --}}
    <header class="admin-topbar">

        <div>
            <span class="dashboard-label">MANAJEMEN LAPANGAN</span>

            <h1>Edit Tarif</h1>

            <p>
                Atur harga sewa untuk {{ $lapangan->nama_lapangan }}.
            </p>
        </div>

        {{-- Kembali ke daftar tarif --}}
        <a href="{{ route('admin.tarif.index') }}"
           class="btn-secondary">
            Kembali
        </a>

    </header>


    {{-- Pesan kesalahan validasi --}}
    @if ($errors->any())
        <div class="error-alert">
            <strong>Periksa kembali tarif yang dimasukkan:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- Form untuk memperbarui tarif --}}
    <section class="form-card">

        <div class="form-section-heading">

            <h2>{{ $lapangan->nama_lapangan }}</h2>

            <p>
                Masukkan harga sewa per jam untuk masing-masing kategori.
            </p>

        </div>

        <form
            action="{{ route('admin.tarif.update', $lapangan->id) }}"
            method="POST"
            class="court-form"
        >

            @csrf

            {{-- Mengubah metode POST menjadi PUT --}}
            @method('PUT')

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
                            value="{{ old('harga_weekday_malam', $tarif->get('weekday_malam')?->harga_per_jam) }}"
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
                            value="{{ old('harga_weekend_siang', $tarif->get('weekend_siang')?->harga_per_jam) }}"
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
                            value="{{ old('harga_weekend_malam', $tarif->get('weekend_malam')?->harga_per_jam) }}"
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


            {{-- Keterangan aturan pergantian tarif --}}
            <div class="tariff-information">
                <strong>Informasi Tarif</strong><br>

                Weekday berlaku Senin sampai Jumat.<br>

                Weekend berlaku Sabtu dan Minggu.<br>

                Tarif tanpa lampu berlaku sebelum jam mulai lampu,
                sedangkan tarif dengan lampu berlaku mulai jam tersebut.
            </div>


            {{-- Tombol tindakan form --}}
            <div class="form-actions">

                <a href="{{ route('admin.tarif.index') }}"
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

