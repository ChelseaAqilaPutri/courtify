@extends('layouts.admin')

@section('title', 'Edit Pengguna | COURTIFY')

@section('content')

<div class="admin-dashboard">

    {{-- Header halaman edit pengguna --}}
    <header class="admin-topbar">

        <div>
            <span class="dashboard-label">MANAJEMEN PENGGUNA</span>

            <h1>Edit Pengguna</h1>

            <p>
                Perbarui informasi akun {{ $data->nama }}.
            </p>
        </div>

        <a href="{{ route('admin.pengguna.index') }}"
           class="btn-secondary">
            Kembali
        </a>

    </header>


    {{-- Form perubahan data pengguna --}}
    <section class="form-card">

        <div class="form-section-heading">
            <h2>Informasi Akun</h2>

            <p>
                Ubah data pengguna sesuai kebutuhan.
            </p>
        </div>

        <form
            action="{{ route('admin.pengguna.update', $data->id) }}"
            method="POST"
            class="court-form"
        >

            @csrf

            @method('PUT')

            <div class="form-grid">

                {{-- Nama pengguna --}}
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $data->nama) }}"
                        required
                    >

                    @error('nama')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>


                {{-- Username pengguna --}}
                <div class="form-group">
                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username', $data->username) }}"
                        required
                    >

                    @error('username')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>


                {{-- Password tidak wajib diubah --}}
                <div class="form-group">
                    <label for="password">Password Baru</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Kosongkan jika tidak diubah"
                    >

                    <small class="form-hint">
                        Password lama akan tetap digunakan jika kolom ini kosong.
                    </small>

                    @error('password')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>


                {{-- Konfirmasi password baru --}}
                <div class="form-group">
                    <label for="password_confirmation">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                    >
                </div>


                {{-- Mengubah hak akses pengguna --}}
                <div class="form-group">
                    <label for="role">Role Pengguna</label>

                    <select id="role" name="role" required>

                        <option value="penyewa"
                            {{ old('role', $data->role) === 'penyewa' ? 'selected' : '' }}>
                            Penyewa
                        </option>

                        <option value="petugas"
                            {{ old('role', $data->role) === 'petugas' ? 'selected' : '' }}>
                            Petugas
                        </option>

                        <option value="admin"
                            {{ old('role', $data->role) === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                    </select>

                    @error('role')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>


                {{-- Nomor HP --}}
                <div class="form-group">
                    <label for="no_hp">Nomor HP</label>

                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        value="{{ old('no_hp', $data->no_hp) }}"
                        placeholder="Masukkan nomor HP"
                    >

                    @error('no_hp')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

            </div>


            {{-- Tombol tindakan --}}
            <div class="form-actions">

                <a href="{{ route('admin.pengguna.index') }}"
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
