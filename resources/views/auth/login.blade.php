@extends('layouts.guest')

@section('title', 'Masuk | COURTIFY')

@section('content')

<main class="login-page">

    {{-- Bagian kiri: identitas dan informasi aplikasi --}}
    <section class="login-intro">

        {{-- Logo aplikasi COURTIFY --}}
        <div class="intro-logo">
            <img src="{{ asset('images/courtify-logo-login.svg') }}"
                 alt="Logo COURTIFY">
        </div>

        <div class="intro-content">

            {{-- Identitas aplikasi --}}
            <span class="intro-label">
                COURTIFY SPORT CENTER
            </span>

            {{-- Judul utama halaman login --}}
            <h1>
                Rencanakan main.<br>
                Taklukkan lapangan.
            </h1>

            <p class="intro-tagline">
                Book Your Court, Play Your Best.
            </p>

            <p class="intro-description">
                Satu tempat untuk menemukan jadwal,
                memesan lapangan, dan menikmati
                setiap pertandingan.
            </p>

            {{-- Ilustrasi lapangan sebagai elemen dekorasi --}}
            <div class="court-box">
                <div class="court-field">
                    <div class="court-middle-line"></div>
                    <div class="court-circle"></div>
                    <div class="court-ball"></div>
                </div>
            </div>

        </div>

        {{-- Informasi hak cipta --}}
        <footer class="intro-footer">
            © 2026 COURTIFY. Semua hak dilindungi.
        </footer>

    </section>


    {{-- Bagian kanan: form login pengguna --}}
    <section class="login-section">

        <div class="login-card">

            <div class="login-heading">

                <span class="login-label">
                    SELAMAT DATANG KEMBALI
                </span>

                <h2>Masuk ke akun Anda</h2>

                <p>
                    Silakan masukkan username dan password
                    untuk melanjutkan.
                </p>

            </div>

            {{-- Menampilkan pesan berhasil, misalnya setelah logout --}}
            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Form login yang dikirim ke LoginController --}}
            <form action="{{ route('login.process') }}"
                  method="POST"
                  class="login-form">

                {{-- Token keamanan untuk melindungi form --}}
                @csrf

                {{-- Input username --}}
                <div class="input-group">

                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan username"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        required
                        autofocus
                    >

                    {{-- Menampilkan pesan kesalahan username --}}
                    @error('username')
                        <small class="error-message">
                            {{ $message }}
                        </small>
                    @enderror

                </div>

                {{-- Input password --}}
                <div class="input-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input
                         type="password"
                         id="password"
                         name="password"
                         placeholder="Masukkan password"
                         autocomplete="current-password"
                         required
                        >
                        
                        <button
                         type="button"
                         class="toggle-password"
                         id="togglePassword"
                         aria-label="Tampilkan password"
                        >
                        
                        <svg id="eyeIcon"
                         xmlns="http://www.w3.org/2000/svg"
                         width="20"
                         height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                         <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                         <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>

                {{-- Menampilkan pesan kesalahan password --}}
                @error('password')
                <small class="error-message">
                 {{ $message }}
                </small>
                @enderror
               </div>



                {{-- Tombol untuk mengirim data login --}}
                <button type="submit" class="login-button">
                    Masuk
                </button>

            </form>

            {{-- Registrasi akan dibuat pada tahap pengembangan berikutnya --}}

        </div>

        {{-- Informasi hak cipta --}}
        <footer class="login-footer">
            © 2026 COURTIFY Sport Center
        </footer>

    </section>

</main>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const password = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        toggleButton.addEventListener('click', function () {

            if (password.type === 'password') {
                password.type = 'text';

                eyeIcon.innerHTML = `
                    <path d="m3 3 18 18"/>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7s-1.5 3-4 4.7"/>
                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.1 0 2.1-.2 3-.5"/>
                `;

            } else {
                password.type = 'password';

                eyeIcon.innerHTML = `
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
            }
        });
    });
</script>


@endsection

