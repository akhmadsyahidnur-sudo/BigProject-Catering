@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Dashboard CateringZ</h1>
    <p class="text-sm text-slate-600 mt-1">Ringkasan data sistem manajemen catering secara real-time.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <a href="{{ url('/menu') }}" class="bg-white rounded-2xl p-5 shadow-xs hover:shadow-md transition flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center font-bold text-lg">
            M
        </div>
        <div>
            <p class="text-xs text-slate-500">Total Menu</p>
            <p class="text-2xl font-bold text-slate-800">{{ $totalMenu }}</p>
        </div>
    </a>

    <a href="{{ url('/pelanggan') }}" class="bg-white rounded-2xl p-5 shadow-xs hover:shadow-md transition flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-lg">
            P
        </div>
        <div>
            <p class="text-xs text-slate-500">Total Pelanggan</p>
            <p class="text-2xl font-bold text-slate-800">{{ $totalPelanggan }}</p>
        </div>
    </a>

    <a href="{{ url('/acara') }}" class="bg-white rounded-2xl p-5 shadow-xs hover:shadow-md transition flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-lg">
            A
        </div>
        <div>
            <p class="text-xs text-slate-500">Total Acara</p>
            <p class="text-2xl font-bold text-slate-800">{{ $totalAcara }}</p>
        </div>
    </a>

    <a href="{{ url('/pesanan') }}" class="bg-white rounded-2xl p-5 shadow-xs hover:shadow-md transition flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-lg">
            O
        </div>
        <div>
            <p class="text-xs text-slate-500">Total Pesanan</p>
            <p class="text-2xl font-bold text-slate-800">{{ $totalPesanan }}</p>
        </div>
    </a>
</div>
@endsection