<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Mengambil seluruh akun IT Support
        $pengguna = User::where('role', 'it_support')
            ->withCount(['aset', 'kategoriAset'])
            ->orderBy('name')
            ->get();

        // Statistik keseluruhan
        $totalPengguna = $pengguna->count();

        $akunAktif = $pengguna
            ->where('status_akun', 'aktif')
            ->count();

        $totalAset = $pengguna->sum('aset_count');

        $totalKategori = $pengguna->sum('kategori_aset_count');

        return view('admin.dashboard', compact(
            'pengguna',
            'totalPengguna',
            'akunAktif',
            'totalAset',
            'totalKategori'
        ));
    }
}
