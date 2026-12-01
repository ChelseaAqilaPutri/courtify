@extends('layouts.admin')

@section('title', 'Tambah Pengguna | COURTIFY')

@section('content')

<div class="admin-dashboard">

    {{-- Header form tambah pengguna --}}
    <header class="admin-topbar">

        <div>
            <span class="dashboard-label">MANAJEMEN PENGGUNA</span>

            <h1>Tambah Pengguna</h1>

            <p>
                Masukkan informasi akun pengguna baru.
            </p>
        </div>

        <a href="{{ route('admin.pengguna.index') }}"
           class="btn-secondary">
            Kembali
        </a>

    </header>


    {{-- Form untuk membuat akun baru --}}
    <section class="form-card">

        <div class="form-section-heading">
            <h2>Informasi Akun</h2>
            <p>Lengkapi informasi pengguna yang akan didaftarkan.</p>
        </div>

        <form
            action="{{ route('admin.pengguna.store') }}"
            method="POST"
            class="court-form"
        >

            @csrf

            <div class="form-grid">

                {{-- Nama lengkap --}}
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >

                    @error('nama')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>


                {{-- Username untuk login --}}
                <div class="form-group">
                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username"
                        required
                    >

                    @error('username')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>


                {{-- Password akun --}}
                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required
                    >

                    @error('password')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>


                {{-- Konfirmasi password --}}
                <div class="form-group">
                    <label for="password_confirmation">
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        required
                    >
                </div>


                {{-- Pilihan hak akses --}}
                <div class="form-group">
                    <label for="role">Role Pengguna</label>

                    <select id="role" name="role" required>

                        <option value="">Pilih role</option>

                        <option value="penyewa"
                            {{ old('role') === 'penyewa' ? 'selected' : '' }}>
                            Penyewa
                        </option>

                        <option value="petugas"
                            {{ old('role') === 'petugas' ? 'selected' : '' }}>
                            Petugas
                        </option>

                        <option value="admin"
                            {{ old('role') === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                    </select>

                    @error('role')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>


                {{-- Nomor HP pengguna --}}
                <div class="form-group">
                    <label for="no_hp">Nomor HP</label>

                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        value="{{ old('no_hp') }}"
                        placeholder="Masukkan nomor HP"
                    >

                    @error('no_hp')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

            </div>


            {{-- Tombol pembatalan dan penyimpanan --}}
            <div class="form-actions">

                <a href="{{ route('admin.pengguna.index') }}"
                   class="btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn-primary">
                    Simpan Pengguna
                </button>

            </div>

        </form>

    </section>

</div>

@endsection
