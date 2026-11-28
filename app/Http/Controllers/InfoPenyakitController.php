<?php

namespace App\Http\Controllers;

use App\Models\Penyakit;

class InfoPenyakitController extends Controller
{
    public function index()
    {
        return view('info-penyakit', [
            'penyakit' => Penyakit::urut()->get(),
        ]);
    }
}
