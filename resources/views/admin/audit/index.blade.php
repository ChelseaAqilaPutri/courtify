{{-- Menggunakan layout khusus admin --}}
@extends('layouts.admin')

@section('title', 'Audit Log | COURTIFY')

@section('content')

<div class="admin-dashboard">

    {{-- Header halaman audit log --}}
    <header class="admin-topbar">

        <div>
            <span class="dashboard-label">SYSTEM ACTIVITY</span>

            <h1>Audit Log</h1>

            <p>
                Pantau dan telusuri aktivitas pengguna dalam sistem COURTIFY.
            </p>
        </div>

    </header>


    {{-- Ringkasan aktivitas pengguna --}}
    <section class="audit-summary">

        {{-- Jumlah seluruh aktivitas --}}
        <article class="audit-summary-card">

            <span>Total Aktivitas</span>

            <h2>{{ $totalAktivitas }}</h2>

            <p>Seluruh aktivitas pada periode terpilih</p>

        </article>


        {{-- Aktivitas yang terhubung dengan transaksi --}}
        <article class="audit-summary-card">

            <span>Aktivitas Booking</span>

            <h2>{{ $aktivitasBooking }}</h2>

            <p>Aktivitas yang berkaitan dengan transaksi</p>

        </article>


        {{-- Jumlah pengguna yang melakukan aktivitas --}}
        <article class="audit-summary-card">

            <span>Pengguna Aktif</span>

            <h2>{{ $totalPelaku }}</h2>

            <p>Pengguna yang memiliki catatan aktivitas</p>

        </article>

    </section>


    {{-- Filter aktivitas dan tanggal --}}
    <section class="audit-filter-card">

        <div class="audit-filter-heading">

            <h2>Filter Aktivitas</h2>

            <p>
                Cari catatan berdasarkan jenis aktivitas dan periode waktu.
            </p>

        </div>


        <form
            action="{{ route('admin.audit.index') }}"
            method="GET"
            class="audit-filter-form"
        >

            {{-- Filter berdasarkan jenis aktivitas --}}
            <div class="audit-filter-group">

                <label for="aksi">Jenis Aktivitas</label>

                <select id="aksi" name="aksi">

                    <option value="">Semua Aktivitas</option>

                    {{-- Mengambil pilihan aktivitas dari database --}}
                    @foreach ($daftarAksi as $aksi)

                        <option
                            value="{{ $aksi }}"
                            {{ request('aksi') === $aksi ? 'selected' : '' }}
                        >
                            {{ $aksi }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Filter tanggal awal --}}
            <div class="audit-filter-group">

                <label for="start_date">Tanggal Awal</label>

                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="{{ $startDate }}"
                    required
                >

            </div>


            {{-- Filter tanggal akhir --}}
            <div class="audit-filter-group">

                <label for="end_date">Tanggal Akhir</label>

                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="{{ $endDate }}"
                    min="{{ $startDate }}"
                    required
                >

            </div>


            {{-- Tombol menerapkan filter --}}
            <button type="submit" class="btn-primary">
                Terapkan Filter
            </button>

            {{-- Menghapus filter dan kembali ke periode default --}}
            <a
                href="{{ route('admin.audit.index') }}"
                class="btn-secondary"
            >
                Reset
            </a>

        </form>

    </section>


    {{-- Keterangan periode --}}
    <div class="audit-period">

        Periode aktivitas:

        <strong>
            {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
            -
            {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
        </strong>

    </div>


    {{-- Daftar aktivitas pengguna --}}
    <section class="audit-table-section">

        <div class="audit-table-heading">

            <div>
                <h2>Riwayat Aktivitas</h2>

                <p>
                    Catatan seluruh tindakan yang dilakukan pengguna.
                </p>
            </div>

            {{-- Jumlah data yang sedang ditampilkan --}}
            <span class="audit-total-label">
                {{ $aktivitas->total() }} Catatan
            </span>

        </div>


        {{-- Tabel audit log --}}
        <div class="table-responsive">

            <table class="court-table audit-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                        <th>Kode Booking</th>
                        <th>Waktu Aktivitas</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Mengambil data aktivitas dari database --}}
                    @forelse ($aktivitas as $index => $data)

                        <tr>

                            {{-- Nomor urut berdasarkan halaman --}}
                            <td>
                                {{ $aktivitas->firstItem() + $index }}
                            </td>


                            {{-- Nama akun yang melakukan aktivitas --}}
                            <td>

                                <strong>
                                    {{ $data->nama_pengguna ?? $data->username ?? 'Akun tidak tersedia' }}
                                </strong>

                                @if ($data->username)
                                    <small class="audit-username">
                                        {{ '@' . $data->username }}
                                    </small>
                                @endif

                            </td>


                            {{-- Role pengguna --}}
                            <td>

                                @if ($data->role_pengguna)

                                    <span class="audit-role audit-role-{{ $data->role_pengguna }}">
                                        {{ ucfirst($data->role_pengguna) }}
                                    </span>

                                @else

                                    <span class="audit-unknown-role">
                                        Tidak tersedia
                                    </span>

                                @endif

                            </td>


                            {{-- Jenis aktivitas --}}
                            <td>
                                <span class="audit-action">
                                    {{ $data->aksi }}
                                </span>
                            </td>


                            {{-- Kode booking jika aktivitas berkaitan dengan transaksi --}}
                            <td>

                                @if ($data->kode_booking)

                                    <strong class="audit-booking-code">
                                        {{ $data->kode_booking }}
                                    </strong>

                                @elseif ($data->booking_id)

                                    <span class="audit-unknown-role">
                                        Data booking tidak tersedia
                                    </span>

                                @else

                                    <span class="audit-unknown-role">
                                        -
                                    </span>

                                @endif

                            </td>


                            {{-- Waktu aktivitas dilakukan --}}
                            <td>
                                {{ \Carbon\Carbon::parse($data->waktu)->format('d/m/Y H:i:s') }}
                            </td>

                        </tr>

                    @empty

                        {{-- Ditampilkan jika tidak ada aktivitas --}}
                        <tr>
                            <td colspan="6" class="empty-data">

                                <strong>Belum Ada Aktivitas</strong>

                                <p>
                                    Tidak ditemukan catatan aktivitas
                                    pada periode yang dipilih.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Navigasi halaman audit log --}}
        <div class="table-pagination">
            {{ $aktivitas->links() }}
        </div>

    </section>


    {{-- Catatan fungsi audit log --}}
    <div class="audit-information">

        <strong>Informasi Audit Log</strong>

        <p>
            Audit Log digunakan untuk menyimpan dan menelusuri
            aktivitas pengguna, termasuk pembuatan booking,
            konfirmasi pembayaran, pembatalan, dan penyelesaian transaksi.
        </p>

    </div>

</div>

@endsection
