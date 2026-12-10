<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\Konsultasi;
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
            'jumlahKonsultasi' => Konsultasi::count(),
            'konsultasiTerbaru' => Konsultasi::with(['hasilUtama.penyakit', 'detail'])
                ->latest()
                ->take(5)
                ->get(),
            'daftarPenyakit' => Penyakit::withCount(['aturan', 'nilaiCf'])->urut()->get(),
        ]);
    }
}

