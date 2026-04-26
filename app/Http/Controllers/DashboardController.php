<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahBarang = Barang::count();
        $barangDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $barangDikembalikan = Peminjaman::where('status', 'dikembalikan')->count();
        $jumlahPeminjam = Peminjaman::distinct('peminjam')->count('peminjam');
        $peminjamen = Peminjaman::with('barang')->latest()->take(5)->get();

        return view('dashboard', compact(
            'jumlahBarang',
            'barangDipinjam',
            'barangDikembalikan',
            'jumlahPeminjam',
            'peminjamen'
        ));
    }
}
