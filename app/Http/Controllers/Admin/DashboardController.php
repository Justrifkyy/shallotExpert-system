<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\NilaiCf;
use App\Models\Penyakit;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'jumlahPenyakit' => Penyakit::count(),
            'jumlahGejala' => Gejala::count(),
            'jumlahAturan' => Aturan::count(),
            'jumlahNilaiCf' => NilaiCf::count(),
        ]);
    }
}
