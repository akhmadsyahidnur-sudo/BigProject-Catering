
@extends('layouts.app')

@section('title', 'Edit Pembayaran')

@section('content')
<div class="container mx-auto px-4 py-6">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Edit Pembayaran
        </h1>
        <p class="text-gray-500">
            Perbarui informasi pembayaran pesanan catering.
        </p>
    </div>

    <div class="bg-white rounded-lg shadow p-6">

        <form action="{{ route('pembayaran.update', $pembayaran->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-medium mb-2">
                    Kode Pesanan
                </label>

                <input type="text"
                       value="{{ $pembayaran->pesanan->kode_pesanan ?? '-' }}"
                       class="w-full border rounded-lg p-3 bg-gray-100"
                       readonly>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-2">
                    Jumlah Pembayaran
                </label>

                <input type="text"
                       value="Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}"
                       class="w-full border rounded-lg p-3 bg-gray-100"
                       readonly>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-2">
                    Tanggal Pembayaran
                </label>

                <input type="date"
                       name="tanggal_pembayaran"
                       value="{{ old('tanggal_pembayaran', $pembayaran->tanggal_pembayaran) }}"
                       class="w-full border rounded-lg p-3"
                       required>
            </div>

            <div class="mb-6">
                <label class="block font-medium mb-2">
                    Metode Pembayaran
                </label>

                <select name="metode"
                        class="w-full border rounded-lg p-3"
                        required>

                    <option value="Transfer Bank"
                        {{ old('metode', $pembayaran->metode) == 'Transfer Bank' ? 'selected' : '' }}>
                        Transfer Bank
                    </option>

                    <option value="Tunai"
                        {{ old('metode', $pembayaran->metode) == 'Tunai' ? 'selected' : '' }}>
                        Tunai
                    </option>

                    <option value="QRIS"
                        {{ old('metode', $pembayaran->metode) == 'QRIS' ? 'selected' : '' }}>
                        QRIS
                    </option>

                </select>
            </div>

            <div class="flex gap-3">

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                    Simpan Perubahan
                </button>

                <a href="{{ route('pembayaran.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">
                    Kembali
                </a>

            </div>

        </form>

    </div>
</div>
@endsection
