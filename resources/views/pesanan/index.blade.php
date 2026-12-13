@extends('layouts.app')

@section('content')
<!-- Judul Halaman & Badge Jumlah -->
<div class="flex items-center gap-3 mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Data Pesanan</h1>
    <span class="bg-[#243647] text-white text-xs font-medium px-3 py-1 rounded-full">
        {{ $totalPesanan }} Pesanan
    </span>
</div>

<!-- 2 Kartu Ringkasan Atas -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
    <div class="bg-white rounded-2xl p-5 shadow-xs flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-[#e4edf4] text-[#243647] flex items-center justify-center font-bold text-lg">
            P
        </div>
        <p class="text-base font-semibold text-slate-800">
            Total Pesanan: {{ $totalPesanan }}
        </p>
    </div>
    <div class="bg-white rounded-2xl p-5 shadow-xs flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-lg">
            Rp
        </div>
        <p class="text-base font-semibold text-slate-800">
            Total Nilai Pesanan: Rp {{ number_format($pesanans->sum('total_harga'), 0, ',', '.') }}
        </p>
    </div>
</div>

<!-- Panel Utama Tabel -->
<div class="bg-white rounded-3xl p-6 shadow-xs">
    <!-- Tombol Tambah di Kanan Atas -->
    <div class="flex justify-end mb-4">
        <a href="{{ route('pesanan.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2.5 rounded-full transition">
            + Tambah Pesanan
        </a>
    </div>

    <!-- Baris Pencarian -->
    <form action="{{ route('pesanan.index') }}" method="GET" class="flex flex-wrap items-center gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari kode pesanan, pelanggan, acara, menu, atau status..."
               class="flex-1 min-w-[240px] border border-slate-200 rounded-full px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-blue-500">
        <button type="submit"
                class="bg-[#243647] hover:bg-slate-800 text-white text-sm font-medium px-6 py-2.5 rounded-full transition">
            Cari
        </button>
        @if(request('search'))
            <a href="{{ route('pesanan.index') }}"
               class="text-sm font-medium text-slate-600 hover:text-slate-900 px-3 py-2">
                Reset
            </a>
        @endif
    </form>

    <!-- Tabel Data -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-100 text-slate-700">
                    <th class="px-4 py-3 rounded-l-xl font-semibold w-14">No</th>
                    <th class="px-4 py-3 font-semibold">Kode</th>
                    <th class="px-4 py-3 font-semibold">Acara & Pelanggan</th>
                    <th class="px-4 py-3 font-semibold">Menu</th>
                    <th class="px-4 py-3 font-semibold">Porsi</th>
                    <th class="px-4 py-3 font-semibold">Total Harga</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 rounded-r-xl font-semibold text-center w-40">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pesanans as $pesanan)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3.5 text-slate-600">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3.5 font-semibold text-slate-800">{{ $pesanan->kode_pesanan }}</td>
                        <td class="px-4 py-3.5 text-slate-700">
                            <div class="font-medium text-slate-800">{{ $pesanan->acara->nama_acara ?? '-' }}</div>
                            <div class="text-xs text-slate-500">
                                {{ $pesanan->acara->pelanggan->nama_pelanggan ?? '-' }}
                                @if(!empty($pesanan->acara->tanggal_acara))
                                    • {{ \Carbon\Carbon::parse($pesanan->acara->tanggal_acara)->format('d/m/Y') }}
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-slate-700">{{ $pesanan->menu->nama_menu ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-slate-600">{{ $pesanan->jumlah_porsi }}</td>
                        <td class="px-4 py-3.5 font-medium text-slate-800">
                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3.5">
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
                        <td class="px-4 py-3.5">
                            <div class="flex justify-center items-center gap-2">
                                <a href="{{ route('pesanan.edit', $pesanan->id) }}"
                                   class="bg-amber-400 hover:bg-amber-500 text-slate-900 text-xs font-semibold px-4 py-1.5 rounded-full transition">
                                    Edit
                                </a>
                                <form action="{{ route('pesanan.destroy', $pesanan->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-rose-500 hover:bg-rose-600 text-white text-xs font-semibold px-4 py-1.5 rounded-full transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-slate-400">
                            Belum ada data pesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection