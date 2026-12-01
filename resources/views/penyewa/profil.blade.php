{{-- Menggunakan layout khusus penyewa --}}
@extends('layouts.penyewa')

@section('title', 'Profil Saya | COURTIFY')

@section('content')

<div class="tenant-dashboard">

    {{-- Header halaman profil --}}
    <header class="tenant-topbar">

        <div>

            <span class="tenant-label">ACCOUNT SETTINGS</span>

            <h1>Profil Saya</h1>

            <p>
                Lihat dan perbarui informasi akun COURTIFY milikmu.
            </p>

        </div>

        {{-- Kembali ke dashboard --}}
        <a
            href="{{ route('penyewa.dashboard') }}"
            class="btn-secondary"
        >
            Kembali
        </a>

    </header>


    {{-- Pesan berhasil setelah profil diperbarui --}}
    @if (session('success'))

        <div class="success-message">
            {{ session('success') }}
        </div>

    @endif


    {{-- Menampilkan pesan kesalahan validasi --}}
    @if ($errors->any())

        <div class="error-alert">

            <strong>Periksa kembali data yang dimasukkan:</strong>

            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach

        </div>

    @endif


    {{-- Kartu identitas pengguna --}}
    <section class="tenant-profile-overview">

        <div class="tenant-profile-avatar">

            {{-- Menggunakan huruf pertama nama penyewa --}}
            {{ strtoupper(substr($user->nama, 0, 1)) }}

        </div>

        <div class="tenant-profile-identity">

            <span>AKUN PENYEWA</span>

            <h2>{{ $user->nama }}</h2>

            <p>{{ '@' . $user->username }}</p>

        </div>

        {{-- Informasi role akun --}}
        <div class="tenant-profile-role">
            Penyewa
        </div>

    </section>


    {{-- Form untuk memperbarui profil --}}
    <section class="tenant-profile-card">

        <div class="tenant-profile-heading">

            <h2>Informasi Akun</h2>

            <p>
                Pastikan informasi yang kamu masukkan sudah benar.
            </p>

        </div>


        <form
            action="{{ route('penyewa.profil.update') }}"
            method="POST"
            class="tenant-profile-form"
        >

            {{-- Token keamanan Laravel --}}
            @csrf

            {{-- Menggunakan metode PUT untuk memperbarui data --}}
            @method('PUT')


            {{-- Nama lengkap --}}
            <div class="tenant-profile-field">

                <label for="nama">Nama Lengkap</label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama', $user->nama) }}"
                    maxlength="100"
                    required
                >

            </div>


            {{-- Username --}}
            <div class="tenant-profile-field">

                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username', $user->username) }}"
                    maxlength="50"
                    required
                >

            </div>


            {{-- Nomor HP --}}
            <div class="tenant-profile-field">

                <label for="no_hp">Nomor HP</label>

                <input
                    type="tel"
                    id="no_hp"
                    name="no_hp"
                    value="{{ old('no_hp', $user->no_hp) }}"
                    maxlength="20"
                    required
                >

            </div>


            {{-- Role akun hanya ditampilkan, tidak dapat diubah --}}
            <div class="tenant-profile-field">

                <label for="role">Role Akun</label>

                <input
                    type="text"
                    id="role"
                    value="Penyewa"
                    readonly
                >

                <small>
                    Role akun ditetapkan oleh sistem dan tidak dapat diubah
                    melalui halaman profil.
                </small>

            </div>


            {{-- Bagian penggantian password --}}
            <div class="tenant-password-heading">

                <h3>Ubah Password</h3>

                <p>
                    Kosongkan jika tidak ingin mengganti password.
                </p>

            </div>


            {{-- Password baru --}}
            <div class="tenant-profile-field">

                <label for="password">Password Baru</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password baru"
                    autocomplete="new-password"
                >

            </div>


            {{-- Konfirmasi password --}}
            <div class="tenant-profile-field">

                <label for="password_confirmation">
                    Konfirmasi Password Baru
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Masukkan ulang password baru"
                    autocomplete="new-password"
                >

            </div>


            {{-- Tombol tindakan --}}
            <div class="tenant-profile-actions">

                <a
                    href="{{ route('penyewa.dashboard') }}"
                    class="btn-secondary"
                >
                    Batal
                </a>

                <button type="submit" class="tenant-button">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </section>

</div>

@endsection
