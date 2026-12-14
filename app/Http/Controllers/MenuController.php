<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // Menampilkan seluruh data menu
    public function index(Request $request)
    {
        $query = Menu::query();

        // Pencarian berdasarkan nama menu
        if ($request->filled('search')) {
            $query->where(
                'nama_menu',
                'like',
                '%' . $request->search . '%'
            );
        }

        $menus = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('menus.index', compact('menus'));
    }

    // Menampilkan form tambah menu
    public function create()
    {
        return view('menus.create');
    }

    // Menyimpan menu baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:100',
            'kategori' => 'required|in:Makanan,Minuman,Paket Catering',
            'harga' => 'required|numeric|min:1',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'nama_menu',
            'kategori',
            'harga',
            'deskripsi',
        ]);

        // Menyimpan gambar
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('menus', 'public');
        }

        Menu::create($data);

        return redirect()->route('menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    // Menampilkan form edit menu
    public function edit(Menu $menu)
    {
        return view('menus.edit', compact('menu'));
    }

    // Memperbarui data menu
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:100',
            'kategori' => 'required|in:Makanan,Minuman,Paket Catering',
            'harga' => 'required|numeric|min:1',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'nama_menu',
            'kategori',
            'harga',
            'deskripsi',
        ]);

        // Mengganti gambar jika ada gambar baru
        if ($request->hasFile('gambar')) {

            // Menghapus gambar lama
            if ($menu->gambar) {
                Storage::disk('public')->delete($menu->gambar);
            }

            // Menyimpan gambar baru
            $data['gambar'] = $request->file('gambar')
                ->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    // Menghapus menu
    public function destroy(Menu $menu)
    {
        // Menghapus gambar dari penyimpanan
        if ($menu->gambar) {
            Storage::disk('public')->delete($menu->gambar);
        }

        $menu->delete();

        return redirect()->route('menu.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
