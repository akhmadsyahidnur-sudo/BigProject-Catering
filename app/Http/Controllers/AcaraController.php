<?php

namespace App\Http\Controllers;

use App\Models\Acara;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class AcaraController extends Controller
{
    // Menampilkan daftar acara
    
public function index(Request $request)
{
    $search = $request->input('search');

    $acaras = Acara::with('pelanggan')
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_acara', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($pelanggan) use ($search) {
                        $pelanggan->where('nama_pelanggan', 'like', "%{$search}%");
                    });
            });
        })
        ->latest()
        ->get();

    return view('acara.index', compact('acaras', 'search'));
}


    // Form tambah acara
    public function create()
    {
        $pelanggans = Pelanggan::all();

        return view('acara.create', compact('pelanggans'));
    }

    // Menyimpan acara
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_acara' => 'required|string|max:255',
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_acara' => 'required|date',
            'lokasi' => 'required|string|max:255',
        ]);

        Acara::create($validated);

        return redirect()->route('acara.index')
            ->with('success', 'Data acara berhasil ditambahkan!');
    }

    // Form edit acara
    public function edit(Acara $acara)
    {
        $pelanggans = Pelanggan::all();

        return view('acara.edit', compact('acara', 'pelanggans'));
    }

    // Memperbarui acara
    public function update(Request $request, Acara $acara)
    {
        $validated = $request->validate([
            'nama_acara' => 'required|string|max:255',
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_acara' => 'required|date',
            'lokasi' => 'required|string|max:255',
        ]);

        $acara->update($validated);

        return redirect()->route('acara.index')
            ->with('success', 'Data acara berhasil diperbarui!');
    }

    // Menghapus acara
    public function destroy(Acara $acara)
    {
        if ($acara->pesanans()->exists()) {
            return redirect()->route('acara.index')
                ->with('error', 'Acara tidak dapat dihapus karena masih memiliki pesanan!');
        }

        $acara->delete();

        return redirect()->route('acara.index')
            ->with('success', 'Data acara berhasil dihapus!');
    }
}
