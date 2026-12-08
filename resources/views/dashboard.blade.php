@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Overview CateringZ</h1>
    <p class="text-sm text-slate-600 mt-1">Ringkasan data operasional catering dan pesanan acara.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="bg-white rounded-2xl p-5 shadow-xs flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center font-bold text-lg">
            M
        </div>
        <div>
            <p class="text-2xl font-bold text-slate-800">{{ $totalMenu }}</p>
            <p class="text-xs text-slate-500">Total Menu</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-xs flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-lg">
            P
        </div>
        <div>
            <p class="text-2xl font-bold text-slate-800">{{ $totalPelanggan }}</p>
            <p class="text-xs text-slate-500">Total Pelanggan</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-xs flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-lg">
            A
        </div>
        <div>
            <p class="text-2xl font-bold text-slate-800">{{ $totalAcara }}</p>
            <p class="text-xs text-slate-500">Total Acara</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-xs flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-lg">
            O
        </div>
        <div>
            <p class="text-2xl font-bold text-slate-800">{{ $totalPesanan }}</p>
            <p class="text-xs text-slate-500">Total Pesanan</p>
        </div>
    </div>
</div>
@endsection