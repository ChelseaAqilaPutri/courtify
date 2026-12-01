@extends('layouts.admin')

@section('title', 'Pengelolaan Tarif | COURTIFY')

@section('content')

<div class="admin-dashboard">

    {{-- Header halaman pengelolaan tarif --}}
    <header class="admin-topbar">

        <div>
            <span class="dashboard-label">MANAJEMEN LAPANGAN</span>

            <h1>Pengelolaan Tarif</h1>

            <p>
                Atur harga sewa setiap lapangan berdasarkan hari
                dan penggunaan lampu.
            </p>
        </div>

        {{-- Tombol kembali ke daftar lapangan --}}
        <a href="{{ route('admin.lapangan.index') }}"
           class="btn-secondary">
            Kembali ke Lapangan
        </a>

    </header>


    {{-- Pesan berhasil setelah perubahan tarif --}}
    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif


    {{-- Tabel seluruh tarif lapangan --}}
    <section class="court-table-section">

        <div class="table-heading">
            <div>
                <h2>Daftar Tarif Lapangan</h2>

                <p>
                    Setiap lapangan memiliki empat kategori tarif per jam.
                </p>
            </div>
        </div>

        <div class="table-responsive">

            <table class="court-table tariff-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Lapangan</th>
                        <th>Jenis</th>
                        <th>Weekday Siang</th>
                        <th>Weekday Malam</th>
                        <th>Weekend Siang</th>
                        <th>Weekend Malam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Mengulang data tarif setiap lapangan --}}
                    @forelse ($lapangan as $index => $data)

                        <tr>

                            <td>
                                {{ $lapangan->firstItem() + $index }}
                            </td>

                            <td>
                                <strong>{{ $data->nama_lapangan }}</strong>
                            </td>

                            <td>
                                {{ ucfirst($data->nama_jenis) }}
                            </td>

                            {{-- Harga weekday tanpa lampu --}}
                            <td>
                                @if ($data->daftar_tarif->get('weekday_siang'))
                                    Rp{{ number_format((float) $data->daftar_tarif->get('weekday_siang')->harga_per_jam, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Harga weekday dengan lampu --}}
                            <td>
                                @if ($data->daftar_tarif->get('weekday_malam'))
                                    Rp{{ number_format((float) $data->daftar_tarif->get('weekday_malam')->harga_per_jam, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Harga weekend tanpa lampu --}}
                            <td>
                                @if ($data->daftar_tarif->get('weekend_siang'))
                                    Rp{{ number_format((float) $data->daftar_tarif->get('weekend_siang')->harga_per_jam, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Harga weekend dengan lampu --}}
                            <td>
                                @if ($data->daftar_tarif->get('weekend_malam'))
                                    Rp{{ number_format((float) $data->daftar_tarif->get('weekend_malam')->harga_per_jam, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Tombol untuk mengubah tarif lapangan --}}
                            <td>
                                <a
                                    href="{{ route('admin.tarif.edit', $data->id) }}"
                                    class="btn-edit"
                                >
                                    Edit Tarif
                                </a>
                            </td>

                        </tr>

                    @empty

                        {{-- Ditampilkan jika belum ada lapangan --}}
                        <tr>
                            <td colspan="8" class="empty-data">
                                Belum ada data tarif lapangan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Navigasi halaman untuk daftar tarif --}}
        <div class="table-pagination">
            {{ $lapangan->links() }}
        </div>

    </section>

</div>

@endsection
