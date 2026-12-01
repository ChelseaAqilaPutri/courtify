{{-- Menggunakan layout khusus penyewa --}}
@extends('layouts.penyewa')

@section('title', 'Pemesanan Lapangan | COURTIFY')

@section('content')

<div class="tenant-dashboard">

    {{-- Header halaman pemesanan --}}
    <header class="tenant-topbar">

        <div>
            <span class="tenant-label">COURT RESERVATION</span>

            <h1>Pemesanan Lapangan</h1>

            <p>
                Lengkapi jadwal penyewaan lapangan pilihanmu.
            </p>
        </div>

        {{-- Tombol kembali ke jadwal --}}
        <a href="{{ route('penyewa.jadwal.index', ['tanggal' => $tanggal]) }}"
           class="btn-secondary">
            Kembali
        </a>

    </header>


    {{-- Menampilkan kesalahan validasi --}}
    @if ($errors->any())

        <div class="error-alert">

            <strong>Periksa kembali pemesanan:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif


    {{-- Informasi lapangan yang dipilih --}}
    <section class="booking-summary">

        <div class="booking-summary-heading">

            <span class="tenant-label">DETAIL LAPANGAN</span>

            <h2>{{ $lapangan->nama_lapangan }}</h2>

            <p>
                {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}
            </p>

        </div>

        {{-- Menampilkan gambar lapangan jika tersedia --}}
        @if ($lapangan->gambar)

            <img
                src="{{ asset('storage/' . $lapangan->gambar) }}"
                alt="{{ $lapangan->nama_lapangan }}"
                class="booking-court-image"
            >

        @else

            {{-- Tampilan pengganti jika gambar belum tersedia --}}
            <div class="booking-image-placeholder">
                COURTIFY SPORT CENTER
            </div>

        @endif


        {{-- Informasi operasional lapangan --}}
        <div class="booking-detail-grid">

            <div>
                <span>Jenis Lapangan</span>
                <strong>{{ ucfirst($lapangan->nama_jenis ?? 'Lapangan') }}</strong>
            </div>

            <div>
                <span>Jam Operasional</span>
                <strong>
                    {{ substr($lapangan->jam_buka, 0, 5) }}
                    -
                    {{ substr($lapangan->jam_tutup, 0, 5) }}
                </strong>
            </div>

            <div>
                <span>Mulai Penggunaan Lampu</span>
                <strong>
                    {{ substr($lapangan->jam_mulai_lampu, 0, 5) }}
                </strong>
            </div>

            <div>
                <span>Jenis Hari</span>
                <strong>
                    {{ $tipeHari === 'weekday' ? 'Weekday' : 'Weekend' }}
                </strong>
            </div>

        </div>

    </section>


    {{-- Form pengaturan jadwal penyewaan --}}
    <section class="booking-form-card">

        <div class="form-section-heading">

            <h2>Atur Jadwal Penyewaan</h2>

            <p>
                Tentukan jam selesai untuk mengetahui total biaya.
            </p>

        </div>

        <form
            action="{{ route('penyewa.booking.store') }}"
            method="POST"
            class="booking-form"
        >

            {{-- Token keamanan Laravel --}}
            @csrf

            {{-- Mengirim ID lapangan ke controller --}}
            <input type="hidden"
                   name="lapangan_id"
                   value="{{ $lapangan->id }}">

            {{-- Mengirim tanggal booking --}}
            <input type="hidden"
                   name="tanggal"
                   value="{{ $tanggal }}">

            {{-- Mengirim jam mulai dari slot yang dipilih --}}
            <input type="hidden"
                   name="jam_mulai"
                   value="{{ $jamMulai }}">

            <div class="booking-time-grid">

                {{-- Menampilkan tanggal booking --}}
                <div class="form-group">

                    <label>Tanggal Booking</label>

                    <div class="booking-readonly">
                        {{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}
                    </div>

                </div>


                {{-- Menampilkan jam mulai --}}
                <div class="form-group">

                    <label>Jam Mulai</label>

                    <div class="booking-readonly">
                        {{ $jamMulai }}
                    </div>

                </div>


                {{-- Memilih jam selesai --}}
                <div class="form-group">

                    <label for="jam_selesai">Jam Selesai</label>

                    <select
                        id="jam_selesai"
                        name="jam_selesai"
                        required
                    >

                        {{-- Menampilkan pilihan jam selesai yang valid --}}
                        @foreach ($opsiJamSelesai as $waktu)

                            <option
                                value="{{ $waktu }}"
                                {{ old('jam_selesai') === $waktu ? 'selected' : '' }}
                            >
                                {{ $waktu }}
                            </option>

                        @endforeach

                    </select>

                    @error('jam_selesai')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>

            </div>


            {{-- Ringkasan biaya penyewaan --}}
            <div class="booking-price-box">

                <div>
                    <span>Durasi Penyewaan</span>
                    <strong id="durasi_booking">1 Jam</strong>
                </div>

                <div class="booking-total">

                    <span>Estimasi Total Biaya</span>

                    <strong id="total_biaya">Rp0</strong>

                </div>

                <small>
                    Total akhir akan dihitung kembali oleh sistem
                    ketika booking disimpan.
                </small>

            </div>


            {{-- Tombol tindakan pemesanan --}}
            <div class="booking-actions">

                <a href="{{ route('penyewa.jadwal.index', ['tanggal' => $tanggal]) }}"
                   class="btn-secondary">
                    Batal
                </a>

                <button type="submit" class="tenant-button">
                    Pesan Lapangan
                </button>

            </div>

        </form>

    </section>

</div>


{{-- JavaScript untuk menghitung estimasi biaya --}}
<script>

    // Mengambil data tarif dari controller
    const daftarTarif = @json($tarifJavascript);

    // Mengambil jenis hari booking
    const tipeHari = @json($tipeHari);

    // Mengambil waktu mulai penggunaan lampu
    const jamMulaiLampu = @json(substr($lapangan->jam_mulai_lampu, 0, 5));

    // Mengambil jam mulai penyewaan
    const jamMulai = @json($jamMulai);

    // Mengambil elemen pilihan jam selesai
    const pilihanJamSelesai = document.getElementById('jam_selesai');

    // Elemen untuk menampilkan durasi
    const tampilanDurasi = document.getElementById('durasi_booking');

    // Elemen untuk menampilkan total biaya
    const tampilanTotal = document.getElementById('total_biaya');

    /**
     * Menghitung estimasi biaya berdasarkan setiap jam booking.
     */
    function hitungEstimasi() {

        const jamAwal = parseInt(jamMulai.split(':')[0]);

        const jamAkhir = parseInt(
            pilihanJamSelesai.value.split(':')[0]
        );

        let totalBiaya = 0;
        let tarifLengkap = true;

        // Menghitung tarif setiap jam secara terpisah
        for (let jam = jamAwal; jam < jamAkhir; jam++) {

            // Membentuk waktu, misalnya 16:00
            const waktuSekarang =
                String(jam).padStart(2, '0') + ':00';

            // Memeriksa apakah sudah menggunakan lampu
            const pakaiLampu = waktuSekarang >= jamMulaiLampu;

            // Menentukan kategori tarif siang atau malam
            const kategori = pakaiLampu ? 'malam' : 'siang';

            // Menggabungkan kategori hari dan waktu
            const kunciTarif = tipeHari + '_' + kategori;

            // Mengambil harga dari database melalui controller
            const harga = daftarTarif[kunciTarif];

            // Memastikan tarif tersedia
            if (harga === undefined) {
                tarifLengkap = false;
                break;
            }

            // Menambahkan harga ke total biaya
            totalBiaya += Number(harga);
        }

        // Menghitung durasi booking
        const durasi = jamAkhir - jamAwal;

        tampilanDurasi.textContent = durasi + ' Jam';

        // Menampilkan hasil perhitungan dalam format rupiah
        if (tarifLengkap) {

            tampilanTotal.textContent = 'Rp' +
                new Intl.NumberFormat('id-ID').format(totalBiaya);

        } else {

            tampilanTotal.textContent = 'Tarif belum lengkap';

        }

    }

    // Menghitung ulang biaya ketika jam selesai diubah
    pilihanJamSelesai.addEventListener('change', hitungEstimasi);

    // Menghitung biaya ketika halaman pertama kali dibuka
    hitungEstimasi();

</script>

@endsection
