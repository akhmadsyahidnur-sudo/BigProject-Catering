<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CateringZ - Sistem Manajemen Catering</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#e4edf4] text-slate-800 min-h-screen flex">

    <!-- Sidebar Kiri -->
    <aside class="w-64 bg-[#243647] text-white flex flex-col justify-between shrink-0">
        <div>
            <!-- Brand & Profil Admin -->
            <div class="pt-7 pb-6 px-6 text-center">
                <a href="{{ url('/') }}" class="text-2xl font-bold tracking-wide text-white">
                    CateringZ
                </a>
                <div class="mt-5 flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full bg-slate-200 text-[#243647] flex items-center justify-center font-bold text-xl border-2 border-white shadow">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <span class="mt-2.5 text-sm font-medium text-slate-200">
                        {{ auth()->user()->name }}
                    </span>
                </div>

                <!-- Menu Navigasi -->
                <nav class="mt-2 space-y-1.5 pl-4">
                    <a href="{{ url('/') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-full transition {{ request()->is('/') ? 'bg-[#e4edf4] text-slate-900 font-semibold' : 'text-slate-200 hover:bg-slate-700/60' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        Dashboard
                    </a>

                    <a href="{{ url('/menu') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-full transition {{ request()->is('menu*') ? 'bg-[#e4edf4] text-slate-900 font-semibold' : 'text-slate-200 hover:bg-slate-700/60' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Data Menu
                    </a>

                    <a href="{{ url('/pelanggan') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-full transition {{ request()->is('pelanggan*') ? 'bg-[#e4edf4] text-slate-900 font-semibold' : 'text-slate-200 hover:bg-slate-700/60' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Data Pelanggan
                    </a>

                    <a href="{{ url('/acara') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-full transition {{ request()->is('acara*') ? 'bg-[#e4edf4] text-slate-900 font-semibold' : 'text-slate-200 hover:bg-slate-700/60' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Data Acara
                    </a>

                    <a href="{{ url('/pesanan') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-full transition {{ request()->is('pesanan*') ? 'bg-[#e4edf4] text-slate-900 font-semibold' : 'text-slate-200 hover:bg-slate-700/60' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Data Pesanan
                    </a>

                    <a href="{{ url('/pembayaran') }}"
                        class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-l-full transition {{ request()->is('pembayaran*') ? 'bg-[#e4edf4] text-slate-900 font-semibold' : 'text-slate-200 hover:bg-slate-700/60' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        Data Pembayaran
                    </a>
                </nav>
            </div>

            <!-- Tombol Logout Bawah (Disambungkan ke Auth di tahap akhir) -->
            <div class="p-6">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2 text-sm text-slate-300 hover:text-white transition">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>

                        Logout

                    </button>
                </form>
            </div>
    </aside>

    <!-- Area Kanan -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Header Atas -->
        <header class="bg-white px-8 py-4 flex justify-between items-center shadow-xs">
            <h2 class="text-xl font-bold text-slate-800">
                Welcome, {{ auth()->user()->name }}!
            </h2>
        </header>

        <!-- Konten Halaman -->
        <main class="p-8 flex-1">
            @if (session('success'))
            <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
            @endif

            @if (session('error'))
            <div class="mb-5 px-4 py-3 rounded-xl bg-red-100 border border-red-300 text-red-800 text-sm font-medium">
                {{ session('error') }}
            </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>

</html>