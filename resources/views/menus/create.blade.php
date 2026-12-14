@extends('layouts.app')

@section('title', 'Tambah Menu')

@section('content')

<div class="bg-white rounded-xl shadow-sm p-6 max-w-3xl">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">
            Tambah Menu
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            Masukkan informasi menu baru.
        </p>
    </div>

    <form action="{{ route('menu.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <!-- Nama Menu -->
        <div class="mb-5">
            <label class="block text-sm font-medium text-slate-700 mb-2">
                Nama Menu
            </label>

            <input type="text"
                name="nama_menu"
                value="{{ old('nama_menu') }}"
                placeholder="Masukkan nama menu"
                class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm">

            @error('nama_menu')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Kategori -->
        <div class="mb-5">
            <label class="block text-sm font-medium text-slate-700 mb-2">
                Kategori
            </label>

            <select name="kategori"
                class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm">

                <option value="">Pilih kategori</option>

                <option value="Makanan" {{ old('kategori') == 'Makanan' ? 'selected' : '' }}>
                    Makanan
                </option>

                <option value="Minuman" {{ old('kategori') == 'Minuman' ? 'selected' : '' }}>
                    Minuman
                </option>

                <option value="Paket Catering" {{ old('kategori') == 'Paket Catering' ? 'selected' : '' }}>
                    Paket Catering
                </option>

            </select>

            @error('kategori')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Harga -->
        <div class="mb-5">
            <label class="block text-sm font-medium text-slate-700 mb-2">
                Harga
            </label>

            <input type="number"
                name="harga"
                value="{{ old('harga') }}"
                min="1"
                placeholder="Masukkan harga"
                class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm">

            @error('harga')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Deskripsi -->
        <div class="mb-5">
            <label class="block text-sm font-medium text-slate-700 mb-2">
                Deskripsi
            </label>

            <textarea name="deskripsi"
                rows="4"
                placeholder="Masukkan deskripsi menu"
                class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm">{{ old('deskripsi') }}</textarea>

            @error('deskripsi')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Gambar -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-slate-700 mb-2">
                Gambar Menu
            </label>

            <input type="file"
                name="gambar"
                accept=".jpg,.jpeg,.png"
                class="w-full border border-slate-300 rounded-lg px-4 py-2.5 text-sm">

            <p class="text-xs text-slate-500 mt-2">
                Format JPG, JPEG, atau PNG. Maksimal 2 MB.
            </p>

            @error('gambar')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tombol -->
        <div class="flex gap-3">

            <button type="submit"
                class="bg-[#243647] hover:bg-slate-700 text-white px-5 py-2.5 rounded-lg text-sm">
                Simpan
            </button>

            <a href="{{ route('menu.index') }}"
                class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-5 py-2.5 rounded-lg text-sm">
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection