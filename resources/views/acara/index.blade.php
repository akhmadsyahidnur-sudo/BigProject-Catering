
@extends('layouts.app')

@section('content')

<div class="space-y-6">

    <!-- Judul Halaman dan Tombol Tambah -->
    <div class="flex flex-row items-center justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Data Acara
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Mengelola acara yang membutuhkan catering.
            </p>
        </div>

        <a href="{{ route('acara.create') }}"
           class="inline-flex shrink-0 items-center justify-center gap-2 px-5 py-3 bg-[#243647] text-white rounded-xl text-sm font-semibold hover:bg-slate-700 transition">

            <span class="text-lg">+</span>
            Tambah Acara

        </a>

    </div>

    <!-- Form Pencarian Data Acara -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">

        <form action="{{ route('acara.index') }}" method="GET"
            class="flex flex-col sm:flex-row gap-3">

            <div class="relative flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? request('search') }}"
                    placeholder="Cari nama acara, pelanggan, atau lokasi..."
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 focus:border-transparent"
                >
            </div>

            <button type="submit"
                    class="px-6 py-3 bg-[#243647] text-white rounded-xl text-sm font-semibold hover:bg-slate-700 transition">
                Cari
            </button>

            <a href="{{ route('acara.index') }}"
            class="px-6 py-3 bg-slate-100 text-slate-600 rounded-xl text-sm font-semibold hover:bg-slate-200 transition text-center">
                Reset
            </a>

        </form>

    </div>


    <!-- Tabel Data Acara -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

        <!-- Header Tabel -->
        <div class="p-5 border-b border-slate-100">

            <h2 class="font-semibold text-slate-800">
                Daftar Acara
            </h2>

            <p class="text-xs text-slate-500 mt-1">
                Total {{ $acaras->count() }} data acara
            </p>

        </div>


        <!-- Isi Tabel -->
        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-600">

                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama Acara</th>
                        <th class="px-6 py-4">Nama Pelanggan</th>
                        <th class="px-6 py-4">Tanggal Acara</th>
                        <th class="px-6 py-4">Lokasi</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse ($acaras as $acara)

                    <tr class="hover:bg-slate-50 transition">

                        <!-- Nomor -->
                        <td class="px-6 py-4 text-slate-500">
                            {{ $loop->iteration }}
                        </td>


                        <!-- Nama Acara -->
                        <td class="px-6 py-4 font-semibold text-slate-800">
                            {{ $acara->nama_acara }}
                        </td>


                        <!-- Nama Pelanggan -->
                        <td class="px-6 py-4 text-slate-600">
                            {{ $acara->pelanggan->nama_pelanggan ?? '-' }}
                        </td>


                        <!-- Tanggal Acara -->
                        <td class="px-6 py-4 text-slate-600">
                            {{ \Carbon\Carbon::parse($acara->tanggal_acara)->format('d-m-Y') }}
                        </td>


                        <!-- Lokasi -->
                        <td class="px-6 py-4 text-slate-600">
                            {{ $acara->lokasi }}
                        </td>


                        <!-- Tombol Aksi -->
                        <td class="px-6 py-4">

                            <div class="flex justify-center items-center gap-2">

                                <!-- Edit -->
                                <a href="{{ route('acara.edit', $acara->id) }}"
                                   class="px-3 py-2 bg-amber-100 text-amber-700 rounded-lg text-xs font-semibold hover:bg-amber-200 transition">

                                    Edit

                                </a>


                                <!-- Hapus -->
                                <form action="{{ route('acara.destroy', $acara->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus acara ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="px-3 py-2 bg-red-100 text-red-700 rounded-lg text-xs font-semibold hover:bg-red-200 transition">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>


                    @empty

                    <!-- Tampilan Jika Belum Ada Data -->
                    <tr>

                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">

                            <div class="text-4xl mb-3">

                            </div>

                            <p class="font-medium">
                                Belum ada data acara.
                            </p>

                            <p class="text-xs mt-1">
                                Silakan tambahkan acara baru.
                            </p>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
