{{-- Menggunakan layout khusus petugas --}}
@extends('layouts.petugas')

@section('title', 'Buat Booking | COURTIFY')

@section('content')

<div class="staff-dashboard">

    {{-- Header halaman pembuatan booking --}}
    <header class="staff-topbar">

        <div>
            <span class="staff-label">BOOKING MANAGEMENT</span>

            <h1>Buat Booking</h1>

            <p>
                Bantu penyewa melakukan pemesanan lapangan.
            </p>
        </div>

        {{-- Kembali ke daftar transaksi --}}
        <a href="{{ route('petugas.booking.index') }}"
           class="btn-secondary">
            Kembali
        </a>

    </header>


    {{-- Menampilkan seluruh pesan kesalahan validasi --}}
    @if ($errors->any())

        <div class="error-alert">

            <strong>Periksa kembali data booking:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif


    {{-- Informasi jika belum ada penyewa --}}
    @if ($penyewa->isEmpty())

        <div class="error-alert">
            Belum ada akun penyewa yang terdaftar.
            Tambahkan akun penyewa terlebih dahulu melalui Admin.
        </div>

    @endif


    {{-- Informasi jika belum ada lapangan aktif --}}
    @if ($lapangan->isEmpty())

        <div class="error-alert">
            Belum ada lapangan aktif yang dapat dipesan.
        </div>

    @endif


    {{-- Kartu form pembuatan booking --}}
    <section class="staff-booking-card">

        <div class="staff-form-heading">

            <h2>Informasi Pemesanan</h2>

            <p>
                Pilih penyewa, lapangan, tanggal, dan waktu penyewaan.
            </p>

        </div>


        {{-- Form untuk menyimpan booking --}}
        <form
            action="{{ route('petugas.booking.store') }}"
            method="POST"
            id="staffBookingForm"
            class="staff-booking-form"
        >

            {{-- Token keamanan Laravel --}}
            @csrf


            {{-- Memilih akun penyewa --}}
            <div class="staff-form-group">

                <label for="user_id">Nama Penyewa</label>

                <select id="user_id" name="user_id" required>

                    <option value="">Pilih penyewa</option>

                    {{-- Menampilkan seluruh akun dengan role penyewa --}}
                    @foreach ($penyewa as $data)

                        <option
                            value="{{ $data->id }}"
                            {{ (string) old('user_id') === (string) $data->id ? 'selected' : '' }}
                        >
                            {{ $data->nama }} ({{ $data->username }})
                        </option>

                    @endforeach

                </select>

                @error('user_id')
                    <small class="error-message">{{ $message }}</small>
                @enderror

            </div>


            {{-- Memilih lapangan --}}
            <div class="staff-form-group">

                <label for="lapangan_id">Nama Lapangan</label>

                <select
                    id="lapangan_id"
                    name="lapangan_id"
                    required
                >

                    <option value="">Pilih lapangan</option>

                    {{-- Hanya lapangan aktif yang ditampilkan controller --}}
                    @foreach ($lapangan as $data)

                        <option
                            value="{{ $data->id }}"
                            {{ (string) old('lapangan_id') === (string) $data->id ? 'selected' : '' }}
                        >
                            {{ $data->nama_lapangan }} -
                            {{ ucfirst($data->nama_jenis) }}
                        </option>

                    @endforeach

                </select>

                @error('lapangan_id')
                    <small class="error-message">{{ $message }}</small>
                @enderror

            </div>


            {{-- Informasi lapangan yang dipilih --}}
            <div id="selectedCourtInfo" class="staff-selected-court">

                <div>
                    <span>Jam Operasional</span>
                    <strong id="infoJamOperasional">-</strong>
                </div>

                <div>
                    <span>Mulai Penggunaan Lampu</span>
                    <strong id="infoJamLampu">-</strong>
                </div>

                <div>
                    <span>Jenis Lapangan</span>
                    <strong id="infoJenisLapangan">-</strong>
                </div>

            </div>


            {{-- Memilih tanggal booking --}}
            <div class="staff-form-group">

                <label for="tanggal">Tanggal Booking</label>

                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    value="{{ old('tanggal', today()->toDateString()) }}"
                    min="{{ today()->toDateString() }}"
                    required
                >

                @error('tanggal')
                    <small class="error-message">{{ $message }}</small>
                @enderror

            </div>


            {{-- Memilih jam mulai dan jam selesai --}}
            <div class="staff-time-grid">

                <div class="staff-form-group">

                    <label for="jam_mulai">Jam Mulai</label>

                    <select
                        id="jam_mulai"
                        name="jam_mulai"
                        required
                        disabled
                    >

                        <option value="">Pilih jam mulai</option>

                    </select>

                    @error('jam_mulai')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>


                <div class="staff-form-group">

                    <label for="jam_selesai">Jam Selesai</label>

                    <select
                        id="jam_selesai"
                        name="jam_selesai"
                        required
                        disabled
                    >

                        <option value="">Pilih jam selesai</option>

                    </select>

                    @error('jam_selesai')
                        <small class="error-message">{{ $message }}</small>
                    @enderror

                </div>

            </div>


            {{-- Keterangan jadwal --}}
            <div class="staff-booking-note">

                <strong>Informasi Jadwal</strong>

                <p>
                    Pemesanan hanya dapat dilakukan pada jam operasional
                    lapangan. Sistem akan memeriksa jadwal yang bertabrakan
                    kembali ketika booking disimpan.
                </p>

            </div>


            {{-- Ringkasan biaya booking --}}
            <div class="staff-price-box">

                <div>
                    <span>Durasi Penyewaan</span>
                    <strong id="staffDurasi">-</strong>
                </div>

                <div class="staff-price-total">

                    <span>Estimasi Total Biaya</span>

                    <strong id="staffTotalBiaya">Rp0</strong>

                </div>

                <small>
                    Perhitungan akhir dilakukan kembali oleh server.
                </small>

            </div>


            {{-- Tombol simpan dan pembatalan form --}}
            <div class="staff-form-actions">

                <a
                    href="{{ route('petugas.booking.index') }}"
                    class="btn-secondary"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn-primary"
                    {{ $penyewa->isEmpty() || $lapangan->isEmpty() ? 'disabled' : '' }}
                >
                    Simpan Booking
                </button>

            </div>

        </form>

    </section>

</div>


{{-- JavaScript untuk pilihan waktu dan estimasi tarif --}}
<script>

    // Mengambil seluruh data lapangan beserta tarif dari controller
    const daftarLapangan = @json($dataLapangan);

    // Mengambil elemen form
    const pilihLapangan = document.getElementById('lapangan_id');
    const pilihTanggal = document.getElementById('tanggal');
    const pilihJamMulai = document.getElementById('jam_mulai');
    const pilihJamSelesai = document.getElementById('jam_selesai');

    // Mengambil elemen informasi lapangan
    const infoOperasional = document.getElementById('infoJamOperasional');
    const infoJamLampu = document.getElementById('infoJamLampu');
    const infoJenis = document.getElementById('infoJenisLapangan');

    // Mengambil elemen ringkasan biaya
    const tampilanDurasi = document.getElementById('staffDurasi');
    const tampilanTotal = document.getElementById('staffTotalBiaya');

    // Menyimpan pilihan sebelumnya ketika form mengalami validasi gagal
    const jamMulaiLama = @json(old('jam_mulai', ''));
    const jamSelesaiLama = @json(old('jam_selesai', ''));


    /**
     * Mengubah format HH:mm menjadi jumlah menit.
     */
    function keMenit(waktu) {

        const bagian = waktu.split(':');

        return Number(bagian[0]) * 60 + Number(bagian[1]);
    }


    /**
     * Mengubah jumlah menit menjadi format HH:mm.
     */
    function keWaktu(menit) {

        const jam = Math.floor(menit / 60);
        const sisaMenit = menit % 60;

        return String(jam).padStart(2, '0')
            + ':'
            + String(sisaMenit).padStart(2, '0');
    }


    /**
     * Mengisi pilihan jam mulai dan jam selesai.
     */
    function isiPilihan(select, daftarWaktu, teksAwal, nilaiLama = '') {

        // Menghapus seluruh pilihan sebelumnya
        select.innerHTML = '';

        // Membuat pilihan awal
        const pilihanAwal = document.createElement('option');

        pilihanAwal.value = '';
        pilihanAwal.textContent = teksAwal;

        select.appendChild(pilihanAwal);

        // Menambahkan setiap waktu yang tersedia
        daftarWaktu.forEach(function (waktu) {

            const option = document.createElement('option');

            option.value = waktu;
            option.textContent = waktu;

            // Mengembalikan pilihan lama jika masih valid
            if (waktu === nilaiLama) {
                option.selected = true;
            }

            select.appendChild(option);

        });

        // Mengaktifkan pilihan jika ada waktu yang tersedia
        select.disabled = daftarWaktu.length === 0;

        // Mengambil pilihan pertama jika belum ada pilihan lama
        if (!nilaiLama && daftarWaktu.length > 0) {
            select.selectedIndex = 1;
        }
    }


    /**
     * Memperbarui informasi ketika lapangan dipilih.
     */
    function perbaruiInformasiLapangan() {

        const data = daftarLapangan[pilihLapangan.value];

        if (!data) {

            infoOperasional.textContent = '-';
            infoJamLampu.textContent = '-';
            infoJenis.textContent = '-';

            return;
        }

        // Menampilkan jam operasional lapangan
        infoOperasional.textContent =
            data.jam_buka + ' - ' + data.jam_tutup;

        // Menampilkan jam mulai penggunaan lampu
        infoJamLampu.textContent = data.jam_mulai_lampu;

        // Menampilkan nama jenis lapangan
        infoJenis.textContent = data.nama_jenis;

    }


    /**
     * Membuat pilihan jam mulai berdasarkan operasional lapangan.
     */
    function perbaruiJamMulai(nilaiLama = '') {

        const data = daftarLapangan[pilihLapangan.value];

        if (!data || !pilihTanggal.value) {

            isiPilihan(
                pilihJamMulai,
                [],
                'Pilih jam mulai'
            );

            isiPilihan(
                pilihJamSelesai,
                [],
                'Pilih jam selesai'
            );

            hitungEstimasi();

            return;
        }

        const awal = keMenit(data.jam_buka);
        const akhir = keMenit(data.jam_tutup);

        const tanggalHariIni = new Date().toLocaleDateString('en-CA');

        const sekarang = new Date();

        const menitSekarang =
            sekarang.getHours() * 60 + sekarang.getMinutes();

        const daftarWaktu = [];

        // Menghasilkan pilihan jam mulai setiap satu jam
        for (
            let menit = awal;
            menit < akhir;
            menit += 60
        ) {

            // Jika booking hari ini, jam yang sudah dimulai tidak ditawarkan
            if (
                pilihTanggal.value === tanggalHariIni &&
                menit <= menitSekarang
            ) {
                continue;
            }

            daftarWaktu.push(keWaktu(menit));

        }

        // Menampilkan pilihan jam mulai
        isiPilihan(
            pilihJamMulai,
            daftarWaktu,
            'Pilih jam mulai',
            nilaiLama
        );

        // Memperbarui pilihan jam selesai
        perbaruiJamSelesai();

    }


    /**
     * Membuat pilihan jam selesai setelah jam mulai.
     */
    function perbaruiJamSelesai(nilaiLama = '') {

        const data = daftarLapangan[pilihLapangan.value];

        if (!data || !pilihJamMulai.value) {

            isiPilihan(
                pilihJamSelesai,
                [],
                'Pilih jam selesai'
            );

            hitungEstimasi();

            return;
        }

        const waktuMulai = keMenit(pilihJamMulai.value);
        const waktuTutup = keMenit(data.jam_tutup);

        const daftarWaktu = [];

        // Pilihan jam selesai dimulai satu jam setelah jam mulai
        for (
            let menit = waktuMulai + 60;
            menit <= waktuTutup;
            menit += 60
        ) {

            daftarWaktu.push(keWaktu(menit));

        }

        // Menampilkan seluruh pilihan jam selesai
        isiPilihan(
            pilihJamSelesai,
            daftarWaktu,
            'Pilih jam selesai',
            nilaiLama
        );

        // Menghitung estimasi biaya setelah pilihan diperbarui
        hitungEstimasi();

    }


    /**
     * Menghitung estimasi biaya sesuai kategori tarif.
     */
    function hitungEstimasi() {

        const data = daftarLapangan[pilihLapangan.value];

        // Memeriksa apakah semua pilihan sudah diisi
        if (
            !data ||
            !pilihTanggal.value ||
            !pilihJamMulai.value ||
            !pilihJamSelesai.value
        ) {

            tampilanDurasi.textContent = '-';
            tampilanTotal.textContent = 'Rp0';

            return;
        }

        // Menentukan apakah tanggal termasuk weekday atau weekend
        const tanggalDipilih = new Date(
            pilihTanggal.value + 'T00:00:00'
        );

        const hari = tanggalDipilih.getDay();

        const tipeHari = [0, 6].includes(hari)
            ? 'weekend'
            : 'weekday';

        const jamAwal = keMenit(pilihJamMulai.value);
        const jamAkhir = keMenit(pilihJamSelesai.value);
        const jamMulaiLampu = keMenit(data.jam_mulai_lampu);

        let totalBiaya = 0;
        let tarifLengkap = true;

        // Menghitung tarif untuk setiap jam penyewaan
        for (
            let menit = jamAwal;
            menit < jamAkhir;
            menit += 60
        ) {

            // Menentukan apakah jam tersebut sudah menggunakan lampu
            const pakaiLampu = menit >= jamMulaiLampu;

            const kategoriWaktu = pakaiLampu
                ? 'malam'
                : 'siang';

            const kunciTarif = tipeHari + '_' + kategoriWaktu;

            // Mengambil harga sesuai kategori tarif
            const harga = data.tarif[kunciTarif];

            if (harga === undefined) {

                tarifLengkap = false;
                break;

            }

            // Menambahkan harga per jam ke total biaya
            totalBiaya += Number(harga);

        }

        // Menghitung durasi penyewaan
        const durasi = (jamAkhir - jamAwal) / 60;

        tampilanDurasi.textContent = durasi + ' Jam';

        // Menampilkan hasil perhitungan dalam format rupiah
        if (tarifLengkap) {

            tampilanTotal.textContent = 'Rp' +
                new Intl.NumberFormat('id-ID').format(totalBiaya);

        } else {

            tampilanTotal.textContent = 'Tarif belum lengkap';

        }

    }


    // Memperbarui data saat lapangan berubah
    pilihLapangan.addEventListener('change', function () {

        perbaruiInformasiLapangan();

        perbaruiJamMulai();

    });


    // Memperbarui pilihan waktu saat tanggal berubah
    pilihTanggal.addEventListener('change', function () {

        perbaruiJamMulai();

    });


    // Memperbarui pilihan jam selesai saat jam mulai berubah
    pilihJamMulai.addEventListener('change', function () {

        perbaruiJamSelesai();

    });


    // Memperbarui biaya saat jam selesai berubah
    pilihJamSelesai.addEventListener('change', hitungEstimasi);


    // Menampilkan data lama ketika form dibuka kembali setelah validasi gagal
    perbaruiInformasiLapangan();

    perbaruiJamMulai(jamMulaiLama);

    if (jamMulaiLama) {
        perbaruiJamSelesai(jamSelesaiLama);
    }

</script>

@endsection
