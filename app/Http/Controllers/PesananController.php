<?php

namespace App\Http\Controllers;

use App\Models\Acara;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::with(['acara.pelanggan', 'menu', 'pembayaran']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_pesanan', 'like', '%' . $search . '%')
                  ->orWhere('status', 'like', '%' . $search . '%')
                  ->orWhereHas('acara', function ($a) use ($search) {
                      $a->where('nama_acara', 'like', '%' . $search . '%')
                        ->orWhereHas('pelanggan', function ($p) use ($search) {
                            $p->where('nama_pelanggan', 'like', '%' . $search . '%');
                        });
                  })
                  ->orWhereHas('menu', function ($m) use ($search) {
                      $m->where('nama_menu', 'like', '%' . $search . '%');
                  });
            });
        }

        $pesanans = $query->latest()->paginate(10)->withQueryString();

        $totalPesanan = Pesanan::count();
        $totalDiproses = Pesanan::where('status', 'Diproses')->count();
        $totalDikonfirmasi = Pesanan::where('status', 'Dikonfirmasi')->count();
        $totalSelesai = Pesanan::where('status', 'Selesai')->count();
        $totalDibatalkan = Pesanan::where('status', 'Dibatalkan')->count();

        return view('pesanan.index', compact(
            'pesanans',
            'totalPesanan',
            'totalDiproses',
            'totalDikonfirmasi',
            'totalSelesai',
            'totalDibatalkan'
        ));
    }

    public function create()
    {
        $acaras = Acara::with('pelanggan')->latest()->get();
        $menus = Menu::orderBy('nama_menu')->get();

        return view('pesanan.create', compact('acaras', 'menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'acara_id' => 'required|exists:acaras,id',
            'menu_id' => 'required|exists:menus,id',
            'kode_pesanan' => 'required|string|max:50|unique:pesanans,kode_pesanan',
            'jumlah_porsi' => 'required|integer|min:1',
            'status' => 'required|string|in:Diproses,Dikonfirmasi,Selesai,Dibatalkan',
        ]);

        $menu = Menu::findOrFail($validated['menu_id']);
        $validated['total_harga'] = $menu->harga * $validated['jumlah_porsi'];

        Pesanan::create($validated);

        return redirect()->route('pesanan.index')
                         ->with('success', 'Data pesanan berhasil ditambahkan.');
    }

    public function edit(Pesanan $pesanan)
    {
        $acaras = Acara::with('pelanggan')->latest()->get();
        $menus = Menu::orderBy('nama_menu')->get();

        return view('pesanan.edit', compact('pesanan', 'acaras', 'menus'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate([
            'acara_id' => 'required|exists:acaras,id',
            'menu_id' => 'required|exists:menus,id',
            'kode_pesanan' => 'required|string|max:50|unique:pesanans,kode_pesanan,' . $pesanan->id,
            'jumlah_porsi' => 'required|integer|min:1',
            'status' => 'required|string|in:Diproses,Dikonfirmasi,Selesai,Dibatalkan',
        ]);

        $menu = Menu::findOrFail($validated['menu_id']);
        $validated['total_harga'] = $menu->harga * $validated['jumlah_porsi'];

        $pesanan->update($validated);

        return redirect()->route('pesanan.index')
                         ->with('success', 'Data pesanan berhasil diperbarui.');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();

        return redirect()->route('pesanan.index')
                         ->with('success', 'Data pesanan berhasil dihapus.');
    }
}