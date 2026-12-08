@extends('layouts.app')

@section('content')
<!-- Judul Halaman & Badge Jumlah -->
<div class="flex items-center gap-3 mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Data Pelanggan</h1>
    <span class="bg-[#243647] text-white text-xs font-medium px-3 py-1 rounded-full">
        {{ $totalPelanggan }} Orang
    </span>
</div>

<!-- 2 Kartu Ringkasan Atas -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
    <div class="bg-white rounded-2xl p-5 shadow-xs flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-[#e4edf4] text-[#243647] flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </div>
        <p class="text-base font-semibold text-slate-800">
            Total Pelanggan: {{ $totalPelanggan }}
        </p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-xs flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <p class="text-base font-semibold text-slate-800">
            Pelanggan Aktif
        </p>
    </div>
</div>

<!-- Panel Utama Tabel -->
<div class="bg-white rounded-3xl p-6 shadow-xs">
    <!-- Tombol Tambah di Kanan Atas -->
    <div class="flex justify-end mb-4">
        <a href="{{ route('pelanggan.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2.5 rounded-full transition">
            + Tambah Pelanggan
        </a>
    </div>

    <!-- Baris Pencarian -->
    <form action="{{ route('pelanggan.index') }}" method="GET" class="flex flex-wrap items-center gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama, nomor telepon, atau alamat..."
               class="flex-1 min-w-\[240px] border border-slate-200 rounded-full px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-blue-500">
        <button type="submit"
                class="bg-[#243647] hover:bg-slate-800 text-white text-sm font-medium px-6 py-2.5 rounded-full transition">
            Cari
        </button>
        @if(request('search'))
            <a href="{{ route('pelanggan.index') }}"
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
                    <th class="px-4 py-3 font-semibold">Nama Pelanggan</th>
                    <th class="px-4 py-3 font-semibold">Nomor Telepon</th>
                    <th class="px-4 py-3 font-semibold">Alamat</th>
                    <th class="px-4 py-3 rounded-r-xl font-semibold text-center w-40">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pelanggans as $pelanggan)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3.5 text-slate-600">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3.5 font-medium text-slate-800">{{ $pelanggan->nama_pelanggan }}</td>
                        <td class="px-4 py-3.5 text-slate-600">{{ $pelanggan->no_telepon }}</td>
                        <td class="px-4 py-3.5 text-slate-600">{{ $pelanggan->alamat }}</td>
                        <td class="px-4 py-3.5">
                            <div class="flex justify-center items-center gap-2">
                                <a href="{{ route('pelanggan.edit', $pelanggan->id) }}"
                                   class="bg-amber-400 hover:bg-amber-500 text-slate-900 text-xs font-semibold px-4 py-1.5 rounded-full transition">
                                    Edit
                                </a>
                                <form action="{{ route('pelanggan.destroy', $pelanggan->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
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
                        <td colspan="5" class="px-4 py-8 text-center text-slate-400">
                            Belum ada data pelanggan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection