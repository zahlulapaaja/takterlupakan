<?php

namespace App\Http\Controllers;

use App\Models\Master\Pegawai;
use App\Models\Surat\NoFp;
use App\Models\Surat\NoSuratMasukKeluar;
use App\Models\Surat\NoSuratTim;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function landing()
    {
        $pegawai = Pegawai::active()
            ->orderByRaw("
            CASE
                WHEN LOWER(jabatan) LIKE '%kepala%' THEN 1
                WHEN LOWER(jabatan) LIKE '%kasubbag umum%' THEN 2
                WHEN LOWER(jabatan) LIKE '%madya%' THEN 3
                WHEN LOWER(jabatan) LIKE '%muda%' THEN 4
                WHEN LOWER(jabatan) LIKE '%pertama%' THEN 5
                ELSE 6
            END ASC
        ")
            ->orderBy('nama', 'asc') // Urutan sekunder berdasarkan nama (opsional)
            ->get();

        return view('landing', compact('pegawai'));
    }

    public function soon()
    {
        return view('coming-soon');
    }

    public function no_surat()
    {

        $no['fp'] = NoFp::latest('no')->where('tahun', date("Y"))->first();
        $no['masuk-keluar'] = NoSuratMasukKeluar::latest('no')->where('tahun', date("Y"))->first();
        $no['tim'] = NoSuratTim::latest('no')->where('tahun', date("Y"))->first();

        // kondisi jika data kosong
        $last_no['fp'] = $last_no['masuk-keluar'] = $last_no['tim'] = '000';
        if ($no['fp']) $last_no['fp'] = $no['fp']->no;
        if ($no['masuk-keluar']) $last_no['masuk-keluar'] = $no['masuk-keluar']->no;
        if ($no['tim']) $last_no['tim'] = $no['tim']->no;

        return view('no-surat.index', compact('last_no'));
    }

    public function master()
    {
        return view('master.index');
    }

    public function matriks()
    {
        return view('matriks.index');
    }
}
