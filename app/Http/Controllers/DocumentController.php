<?php

namespace App\Http\Controllers;

use App\Models\Sme;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    /**
     * Membangkitkan PDF Tanda Daftar Binaan UMKM.
     */
    public function cetakSertifikatSme(Sme $sme)
    {
        // Load view blade dan injeksi data UMKM ke dalamnya
        $pdf = Pdf::loadView('pdf.sertifikat-binaan', compact('sme'));
        
        // Atur ukuran kertas ke A4 Portrait
        $pdf->setPaper('A4', 'portrait');
        
        // Stream akan membuka PDF di tab baru, bukan langsung mendownloadnya
        return $pdf->stream('Tanda_Daftar_Binaan_' . $sme->nik . '.pdf');
    }
}