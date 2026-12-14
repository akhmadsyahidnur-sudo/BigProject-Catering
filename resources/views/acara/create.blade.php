@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('acara.index') }}"
           class="text-sm text-slate-500 hover:text-slate-800">
            ← Kembali ke Data Acara
        </a>

        <h1 class="text-2xl font-bold text-slate-800 mt-3">
            Tambah Acara
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            Masukkan informasi acara catering baru.
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

        <form action="{{ route('acara.store') }}" method="POST">
            @csrf

            <div class="space-y-5">

                <!-- Nama Acara -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Nama Acara
                    </label>

                    <input type="text"
                           name="nama_acara"
                           value="{{ old('nama_acara') }}"
                           placeholder="Contoh: Pernikahan"
                           class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400"
                           required>

                    @error('nama_acara')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama Pelanggan -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Nama Pelanggan
                    </label>

                    <select name="pelanggan_id"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400"
                            required>

                        <option value="">-- Pilih Pelanggan --</option>

                        @foreach ($pelanggans as $pelanggan)
                            <option value="{{ $pelanggan->id }}"
                                {{ old('pelanggan_id') == $pelanggan->id ? 'selected' : '' }}>
                                {{ $pelanggan->nama_pelanggan }}
                            </option>
                        @endforeach

                    </select>

                    @error('pelanggan_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror

                    @if ($pelanggans->isEmpty())
                        <p class="text-amber-600 text-xs mt-2">
                            Belum ada pelanggan. Tambahkan data pelanggan terlebih dahulu.
                        </p>
                    @endif
                </div>

                <!-- Tanggal Acara -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Tanggal Acara
                    </label>

                    <input type="date"
                           name="tanggal_acara"
                           value="{{ old('tanggal_acara') }}"
                           class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400"
                           required>

                    @error('tanggal_acara')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Lokasi -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Lokasi
                    </label>

                    <textarea name="lokasi"
                              rows="3"
                              placeholder="Masukkan alamat atau lokasi acara"
                              class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400"
                              required>{{ old('lokasi') }}</textarea>

                    @error('lokasi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Tombol -->
            <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-slate-100">

                <a href="{{ route('acara.index') }}"
                   class="px-5 py-3 border border-slate-300 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-3 bg-[#243647] text-white rounded-xl text-sm font-semibold hover:bg-slate-700 transition">
                    Simpan Acara
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
