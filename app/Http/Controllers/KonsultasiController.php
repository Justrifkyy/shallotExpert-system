<?php

namespace App\Http\Controllers;

use App\Services\DiagnosisService;
use Illuminate\Http\Request;

/**
 * TODO (langkah berikutnya): lihat docs -> pages.konsultasi, forms.konsultasi,
 * business_logic.pipeline, view_models.hasil_diagnosa.
 */
class KonsultasiController extends Controller
{
    public function __construct(protected DiagnosisService $diagnosis)
    {
    }

    /** GET /konsultasi: form pilih gejala + tingkat keyakinan. */
    public function create()
    {
        abort(501, 'Halaman konsultasi belum diimplementasi.');
    }

    /** POST /konsultasi: validasi, jalankan diagnosa, redirect ke hasil. */
    public function store(Request $request)
    {
        abort(501, 'Proses diagnosa belum diimplementasi.');
    }

    /** GET /konsultasi/{token}: halaman hasil diagnosa. */
    public function show(string $token)
    {
        abort(501, 'Halaman hasil belum diimplementasi.');
    }
}
