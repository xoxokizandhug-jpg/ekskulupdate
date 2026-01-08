<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalEkskul'      => DB::table('ekskul')->count(),
            'totalSiswa'       => DB::table('siswa')->count(),
            'totalGuru'        => DB::table('guru')->count(),
            'totalPendaftaran' => DB::table('pendaftaran')->count(),
        ]);
    }
}
