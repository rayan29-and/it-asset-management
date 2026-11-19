<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Maintenance;

use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');

        // Hanya mengambil maintenance dari aset milik user yang login
        $query = Maintenance::with('aset')
            ->whereHas('aset', function ($q) {
                $q->where('user_id', Auth::id());
            });

        /*
        |--------------------------------------------------------------------------
        | FILTER 1
        | Hanya tanggal mulai yang diisi
        |--------------------------------------------------------------------------
        */

        if ($tanggalMulai && !$tanggalSelesai) {

            $query->whereDate(
                'tanggal_masuk',
                '=',
                $tanggalMulai
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER 2
        | Hanya tanggal selesai yang diisi
        |--------------------------------------------------------------------------
        */

        elseif (!$tanggalMulai && $tanggalSelesai) {

            $query->whereDate(
                'tanggal_selesai',
                '=',
                $tanggalSelesai
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER 3
        | Tanggal mulai dan tanggal selesai diisi
        |--------------------------------------------------------------------------
        */

        elseif ($tanggalMulai && $tanggalSelesai) {

            $query->whereDate(
                'tanggal_masuk',
                '>=',
                $tanggalMulai
            );

            $query->whereDate(
                'tanggal_selesai',
                '<=',
                $tanggalSelesai
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA
        |--------------------------------------------------------------------------
        */

        $maintenance = $query
            ->orderBy('tanggal_masuk', 'desc')
            ->get();

        return view('laporan.index', compact('maintenance'));
    }


    /*
    |--------------------------------------------------------------------------
    | CETAK LAPORAN MAINTENANCE PDF
    |--------------------------------------------------------------------------
    */

    public function maintenancePdf($id)
    {
        // Mengambil data maintenance milik user yang sedang login
        $maintenance = Maintenance::with('aset.kategori')
            ->whereHas('aset', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->findOrFail($id);

        // Mengambil data aset dari maintenance
        $aset = $maintenance->aset;

        // Membuat laporan PDF
        $pdf = Pdf::loadView(
            'laporan.pdf-aset',
            compact('aset', 'maintenance')
        );

        $pdf->setPaper('A4', 'portrait');

        // Nama file PDF berdasarkan kode aset dan ID maintenance
        return $pdf->stream(
            'Laporan-Maintenance-' .
            $aset->kode_aset . '-' .
            $maintenance->id . '.pdf'
        );
    }
}
