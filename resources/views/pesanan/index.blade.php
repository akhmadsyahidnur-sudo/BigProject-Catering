@extends('layouts.app')

@section('title', 'Data Pesanan')

@section('content')

<div class="bg-white rounded-xl shadow-sm p-6">

    <!-- Judul dan Keterangan Halaman -->
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-slate-800">
            Data Pesanan
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            Kelola daftar pesanan acara catering CateringZ.
        </p>
    </div>

    <!-- Baris Ringkasan Status Horizontal Rata Kiri-Kanan Sejajar Tombol Tambah -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 w-full mb-6">

        <div class="flex-1 min-w-0" style="display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 0.875rem;">
            <div class="bg-slate-100 border border-slate-200/70 rounded-2xl px-4 py-3.5 shadow-2xs text-center">
                <p class="text-xs font-medium text-slate-500">Total Pesanan</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $totalPesanan }}</p>
            </div>

            <div class="bg-white border border-slate-200/70 rounded-2xl px-4 py-3.5 shadow-2xs text-center">
                <p class="text-xs font-medium text-slate-500">Diproses</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $totalDiproses }}</p>
            </div>

            <div class="bg-white border border-slate-200/70 rounded-2xl px-4 py-3.5 shadow-2xs text-center">
                <p class="text-xs font-medium text-slate-500">Dikonfirmasi</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $totalDikonfirmasi }}</p>
            </div>

            <div class="bg-white border border-slate-200/70 rounded-2xl px-4 py-3.5 shadow-2xs text-center">
                <p class="text-xs font-medium text-slate-500">Selesai</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $totalSelesai }}</p>
            </div>

            <div class="bg-white border border-slate-200/70 rounded-2xl px-4 py-3.5 shadow-2xs text-center">
                <p class="text-xs font-medium text-slate-500">Dibatalkan</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $totalDibatalkan }}</p>
            </div>
        </div>

        <a href="{{ route('pesanan.create') }}"
            class="bg-[#243647] hover:bg-slate-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition text-center shrink-0 self-start lg:self-center">
            + Tambah Pesanan
        </a>

    </div>

    <!-- Pencarian -->
    <form action="{{ route('pesanan.index') }}"
        method="GET"
        class="flex flex-col sm:flex-row gap-2 mb-5">

        <input type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari kode pesanan, pelanggan, acara, menu, atau status..."
            class="border border-slate-300 rounded-lg px-4 py-2.5 text-sm w-full sm:max-w-sm">

        <button type="submit"
            class="bg-[#243647] hover:bg-slate-700 text-white px-5 py-2.5 rounded-lg text-sm">
            Cari
        </button>

        <a href="{{ route('pesanan.index') }}"
            class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-5 py-2.5 rounded-lg text-sm text-center">
            Reset
        </a>

    </form>

    <!-- Tabel Pesanan -->
    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead class="bg-[#e4edf4] text-slate-700">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Acara & Pelanggan</th>
                    <th class="px-4 py-3">Menu</th>
                    <th class="px-4 py-3">Porsi</th>
                    <th class="px-4 py-3">Total Harga</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-center">Status Pembayaran</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-200">

                @forelse ($pesanans as $pesanan)

                <tr class="hover:bg-slate-50">

                    <td class="px-4 py-3 text-slate-600">
                        {{ method_exists($pesanans, 'firstItem') ? $pesanans->firstItem() + $loop->index : $loop->iteration }}
                    </td>

                    <td class="px-4 py-3 font-semibold text-slate-800">
                        {{ $pesanan->kode_pesanan }}
                    </td>

                    <td class="px-4 py-3 text-slate-700">
                        <div class="font-medium text-slate-800">
                            {{ $pesanan->acara->nama_acara ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-500">
                            {{ $pesanan->acara->pelanggan->nama_pelanggan ?? '-' }}
                            @if(!empty($pesanan->acara->tanggal_acara))
                                - {{ \Carbon\Carbon::parse($pesanan->acara->tanggal_acara)->format('d/m/Y') }}
                            @endif
                        </div>
                    </td>

                    <td class="px-4 py-3 text-slate-700">
                        {{ $pesanan->menu->nama_menu ?? '-' }}
                    </td>

                    <td class="px-4 py-3 text-slate-600">
                        {{ $pesanan->jumlah_porsi }}
                    </td>

                    <td class="px-4 py-3 font-medium text-slate-800">
                        Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                    </td>

                    <td class="px-4 py-3">
                        @php
                            $badgeClass = match($pesanan->status) {
                                'Selesai' => 'bg-emerald-100 text-emerald-700',
                                'Dikonfirmasi' => 'bg-sky-100 text-sky-700',
                                'Dibatalkan' => 'bg-rose-100 text-rose-700',
                                default => 'bg-amber-100 text-amber-700',
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                            {{ $pesanan->status }}
                        </span>
                    </td>

                    <td class="px-4 py-3">
                        @php
                            $pembayaran = $pesanan->pembayaran;
                            $statusPembayaran = $pembayaran->status_pembayaran
                                ?? $pembayaran->status
                                ?? 'Belum Bayar';

                            $bayarBadgeClass = match($statusPembayaran) {
                                'Lunas', 'Dibayar', 'Selesai' => 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200',
                                'DP', 'Menunggu Konfirmasi', 'Pending' => 'bg-sky-100 text-sky-700 hover:bg-sky-200',
                                'Dibatalkan', 'Gagal' => 'bg-rose-100 text-rose-700 hover:bg-rose-200',
                                default => 'bg-amber-100 text-amber-700 hover:bg-amber-200',
                            };
                        @endphp
                        <a href="{{ route('pembayaran.index', ['search' => $pesanan->kode_pesanan]) }}"
                            title="Lihat pembayaran untuk kode {{ $pesanan->kode_pesanan }}"
                            class="inline-block px-3 py-1 rounded-full text-xs font-semibold transition {{ $bayarBadgeClass }}">
                            {{ $statusPembayaran }}
                        </a>
                    </td>
                    
                    <td class="px-4 py-3">
                        <div class="flex justify-center gap-2">

                            <a href="{{ route('pesanan.edit', $pesanan->id) }}"
                                class="bg-amber-400 hover:bg-amber-500 text-white px-3 py-1.5 rounded-md text-xs">
                                Edit
                            </a>

                            <form action="{{ route('pesanan.destroy', $pesanan->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-rose-500 hover:bg-rose-600 text-white px-3 py-1.5 rounded-md text-xs">
                                    Hapus
                                </button>

                            </form>

                        </div>
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="8"
                        class="text-center py-8 text-slate-500">
                        Belum ada data pesanan.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination (jika $pesanans menggunakan paginate()) -->
    @if (method_exists($pesanans, 'links'))
    <div class="mt-5">
        {{ $pesanans->links() }}
    </div>
    @endif

</div>

@endsection