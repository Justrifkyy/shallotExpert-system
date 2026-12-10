<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Penyakit;

class InfoPenyakitController extends Controller
{
    public function index()
    {
        return view('info-penyakit', [
            'penyakit' => Penyakit::with(['nilaiCf.gejala'])->urut()->get(),
            'gejala' => Gejala::urut()->get(),
        ]);
    }
}
