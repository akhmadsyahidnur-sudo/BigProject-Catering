<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    // Menampilkan daftar pembayaran
    public function index()
    {
        $pembayarans = Pembayaran::with('pesanan')
            ->latest()
            ->get();

        return view('pembayaran.index', compact('pembayarans'));
    }

    // Menampilkan form tambah pembayaran
    public function create()
    {
        $pesanans = Pesanan::doesntHave('pembayaran')
            ->with(['acara.pelanggan', 'menu'])
            ->get();

        return view('pembayaran.create', compact('pesanans'));
    }

    // Menyimpan pembayaran
    public function store(Request $request)
    {
        $request->validate([
            'pesanan_id' => 'required|exists:pesanans,id|unique:pembayarans,pesanan_id',
            'tanggal_pembayaran' => 'required|date',
            'metode' => 'required|string|max:255',
        ]);

        $pesanan = Pesanan::findOrFail($request->pesanan_id);

        Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'tanggal_pembayaran' => $request->tanggal_pembayaran,
            'jumlah_bayar' => $pesanan->total_harga,
            'metode' => $request->metode,
            'status' => 'Lunas',
        ]);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil disimpan.');
    }

    // Menampilkan form edit pembayaran
    public function edit(string $id)
    {
        $pembayaran = Pembayaran::with('pesanan')->findOrFail($id);

        return view('pembayaran.edit', compact('pembayaran'));
    }

    // Memperbarui pembayaran
    public function update(Request $request, string $id)
    {
        $request->validate([
            'tanggal_pembayaran' => 'required|date',
            'metode' => 'required|string|max:255',
        ]);

        $pembayaran = Pembayaran::with('pesanan')->findOrFail($id);

        $pembayaran->update([
            'tanggal_pembayaran' => $request->tanggal_pembayaran,
            'jumlah_bayar' => $pembayaran->pesanan->total_harga,
            'metode' => $request->metode,
            'status' => 'Lunas',
        ]);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil diperbarui.');
    }

    // Menghapus pembayaran
    public function destroy(string $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil dihapus.');
    }
}
