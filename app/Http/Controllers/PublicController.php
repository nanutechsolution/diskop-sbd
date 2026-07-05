<?php

namespace App\Http\Controllers;

use App\Models\BusinessSector;
use App\Models\Cooperative;
use App\Models\Sme;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Menampilkan halaman beranda publik dengan data statistik real-time.
     */
    public function index(): View
    {
        // Penarikan data agregat untuk transparansi publik
        $stats = [
            'cooperatives' => Cooperative::where('status', 'aktif')->count(),
            'smes' => Sme::whereIn('status', ['aktif', 'binaan_baru'])->count(),
            'sectors' => BusinessSector::count(),
        ];

        // Memuat sektor bisnis beserta jumlah UMKM yang terkait untuk pemetaan potensi
        $sectors = BusinessSector::withCount('smes')->get();

        return view('welcome', compact('stats', 'sectors'));
    }
}