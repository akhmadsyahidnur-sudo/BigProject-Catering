@extends('layouts.app')

@section('title', 'Data Menu')

@section('content')

<div class="bg-white rounded-xl shadow-sm p-6">

    <!-- Judul dan Tombol Tambah -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Data Menu
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Kelola daftar menu CateringZ.
            </p>
        </div>

        <a href="{{ route('menu.create') }}"
            class="bg-[#243647] hover:bg-slate-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition text-center">
            + Tambah Menu
        </a>

    </div>

    <!-- Pencarian -->
    <form action="{{ route('menu.index') }}"
        method="GET"
        class="flex flex-col sm:flex-row gap-2 mb-5">

        <input type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama menu..."
            class="border border-slate-300 rounded-lg px-4 py-2.5 text-sm w-full sm:max-w-sm">

        <button type="submit"
            class="bg-[#243647] hover:bg-slate-700 text-white px-5 py-2.5 rounded-lg text-sm">
            Cari
        </button>

        <a href="{{ route('menu.index') }}"
            class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-5 py-2.5 rounded-lg text-sm text-center">
            Reset
        </a>

    </form>

    <!-- Tabel Menu -->
    <div class="overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead class="bg-[#e4edf4] text-slate-700">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Gambar</th>
                    <th class="px-4 py-3">Nama Menu</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Deskripsi</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-200">

                @forelse ($menus as $menu)

                <tr class="hover:bg-slate-50">

                    <td class="px-4 py-3">
                        {{ $menus->firstItem() + $loop->index }}
                    </td>

                    <td class="px-4 py-3">
                        @if ($menu->gambar)
                        <img src="{{ asset('storage/' . $menu->gambar) }}"
                            alt="{{ $menu->nama_menu }}"
                            class="w-16 h-16 object-cover rounded-lg">
                        @else
                        <span class="text-xs text-slate-400">
                            Tidak ada gambar
                        </span>
                        @endif
                    </td>

                    <td class="px-4 py-3 font-medium">
                        {{ $menu->nama_menu }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $menu->kategori }}
                    </td>

                    <td class="px-4 py-3">
                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                    </td>

                    <td class="px-4 py-3 max-w-xs">
                        {{ $menu->deskripsi ?: '-' }}
                    </td>

                    <td class="px-4 py-3">
                        <div class="flex justify-center gap-2">

                            <a href="{{ route('menu.edit', $menu->id) }}"
                                class="bg-amber-400 hover:bg-amber-500 text-white px-3 py-1.5 rounded-md text-xs">
                                Edit
                            </a>

                            <form action="{{ route('menu.destroy', $menu->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus menu ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md text-xs">
                                    Hapus
                                </button>

                            </form>

                        </div>
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="7"
                        class="text-center py-8 text-slate-500">
                        Belum ada data menu.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="mt-5">
        {{ $menus->links() }}
    </div>

</div>

@endsection