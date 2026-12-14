
@extends('layouts.app')

@section('title', 'Tambah Pembayaran')

@section('content')
<div class="container mx-auto px-4 py-6">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Tambah Pembayaran
        </h1>
        <p class="text-gray-500">
            Masukkan pembayaran berdasarkan pesanan catering.
        </p>
    </div>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6">

        <form action="{{ route('pembayaran.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block font-medium mb-2">
                    Pilih Pesanan
                </label>

                <select name="pesanan_id"
                        id="pesanan_id"
                        class="w-full border rounded-lg p-3"
                        required>
                    <option value="">-- Pilih Pesanan --</option>

                    @foreach($pesanans as $pesanan)
                        <option value="{{ $pesanan->id }}"
                                data-total="{{ $pesanan->total_harga }}"
                                {{ old('pesanan_id') == $pesanan->id ? 'selected' : '' }}>
                            {{ $pesanan->kode_pesanan }}
                            - {{ $pesanan->acara->nama_acara ?? '-' }}
                        </option>
                    @endforeach
                </select>

                @if($pesanans->isEmpty())
                    <p class="text-red-600 text-sm mt-2">
                        Tidak ada pesanan yang tersedia untuk dibayar.
                    </p>
                @endif
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-2">
                    Total Pembayaran
                </label>

                <input type="text"
                       id="total_harga"
                       class="w-full border rounded-lg p-3 bg-gray-100"
                       value="Rp 0"
                       readonly>
            </div>

            <div class="mb-4">
                <label class="block font-medium mb-2">
                    Tanggal Pembayaran
                </label>

                <input type="date"
                       name="tanggal_pembayaran"
                       value="{{ old('tanggal_pembayaran', date('Y-m-d')) }}"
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
                    <option value="">-- Pilih Metode --</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="Tunai">Tunai</option>
                    <option value="QRIS">QRIS</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        {{ $pesanans->isEmpty() ? 'disabled' : '' }}
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg disabled:opacity-50">
                    Simpan Pembayaran
                </button>

                <a href="{{ route('pembayaran.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

<script>
    const pilihanPesanan = document.getElementById('pesanan_id');
    const totalHarga = document.getElementById('total_harga');

    pilihanPesanan.addEventListener('change', function () {
        const total = this.options[this.selectedIndex].dataset.total || 0;

        totalHarga.value = 'Rp ' + Number(total).toLocaleString('id-ID');
    });

    pilihanPesanan.dispatchEvent(new Event('change'));
</script>
@endsection
