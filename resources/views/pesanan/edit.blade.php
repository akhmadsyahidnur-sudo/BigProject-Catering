<!-- <div>
    Waste no more time arguing what a good man should be, be one. - Marcus Aurelius
</div> -->

@extends('layouts.app')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Edit Data Pesanan</h1>
    <div class="bg-white rounded-3xl p-8 shadow-xs">
        <form action="{{ route('pesanan.update', $pesanan->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kode Pesanan</label>
                <input type="text" name="kode_pesanan" value="{{ old('kode_pesanan', $pesanan->kode_pesanan) }}" required
                       class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                @error('kode_pesanan')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Acara ( & Pelanggan )</label>
                <select name="acara_id" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-blue-500">
                    <option value="">Pilih Acara</option>
                    @foreach ($acaras as $acara)
                        <option value="{{ $acara->id }}"
                                {{ old('acara_id', $pesanan->acara_id) == $acara->id ? 'selected' : '' }}>
                            {{ $acara->nama_acara }} — {{ $acara->pelanggan->nama_pelanggan ?? 'Tanpa Pelanggan' }}
                            ({{ \Carbon\Carbon::parse($acara->tanggal_acara)->format('d/m/Y') }})
                        </option>
                    @endforeach
                </select>
                @error('acara_id')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Menu Catering</label>
                <select name="menu_id" id="menu_id" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-blue-500">
                    <option value="" data-harga="0">Pilih Menu</option>
                    @foreach ($menus as $menu)
                        <option value="{{ $menu->id }}" data-harga="{{ $menu->harga }}"
                                {{ old('menu_id', $pesanan->menu_id) == $menu->id ? 'selected' : '' }}>
                            {{ $menu->nama_menu }} (Rp {{ number_format($menu->harga, 0, ',', '.') }}/porsi)
                        </option>
                    @endforeach
                </select>
                @error('menu_id')
                    <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jumlah Porsi</label>
                    <input type="number" name="jumlah_porsi" id="jumlah_porsi" min="1"
                           value="{{ old('jumlah_porsi', $pesanan->jumlah_porsi) }}" required
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-blue-500">
                    @error('jumlah_porsi')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status Pesanan</label>
                    <select name="status" required
                            class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-blue-500">
                        @foreach (['Diproses', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'] as $st)
                            <option value="{{ $st }}" {{ old('status', $pesanan->status) == $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 flex justify-between items-center">
                <span class="text-sm font-medium text-slate-600">Estimasi Total Harga</span>
                <span id="estimasi_total" class="text-base font-bold text-slate-800">Rp 0</span>
            </div>

            <div class="flex justify-end items-center gap-3 pt-2">
                <a href="{{ route('pesanan.index') }}"
                   class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-5 py-2.5 rounded-full transition">
                    Batal
                </a>
                <button type="submit"
                        class="bg-amber-400 hover:bg-amber-500 text-slate-900 text-sm font-semibold px-6 py-2.5 rounded-full transition">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const menuSelect = document.getElementById('menu_id');
    const porsiInput = document.getElementById('jumlah_porsi');
    const totalDisplay = document.getElementById('estimasi_total');

    function updateEstimasi() {
        const harga = Number(menuSelect.selectedOptions[0]?.dataset.harga || 0);
        const porsi = Math.max(0, Number(porsiInput.value || 0));
        const total = harga * porsi;
        totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    menuSelect.addEventListener('change', updateEstimasi);
    porsiInput.addEventListener('input', updateEstimasi);
    updateEstimasi();
</script>
@endsection