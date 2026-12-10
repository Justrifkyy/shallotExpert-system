<?php

namespace App\Http\Controllers;

use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\Penyakit;

class BerandaController extends Controller
{
    public function index()
    {
        return view('beranda', [
            'jumlahPenyakit' => Penyakit::count(),
            'jumlahGejala' => Gejala::count(),
            'jumlahAturan' => Aturan::count(),
            'jumlahKonsultasi' => Konsultasi::count(),
            'daftarPenyakit' => Penyakit::urut()->get(),
        ]);
    }
}

