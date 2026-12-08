<?php

namespace App\Http\Controllers;

use App\Models\Acara;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMenu = Menu::count();
        $totalPelanggan = Pelanggan::count();
        $totalAcara = Acara::count();
        $totalPesanan = Pesanan::count();

        return view('dashboard', compact('totalMenu', 'totalPelanggan', 'totalAcara', 'totalPesanan'));
    }
}