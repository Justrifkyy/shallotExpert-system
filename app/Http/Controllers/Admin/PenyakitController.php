<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * TODO: CRUD Data Penyakit. Lihat docs -> pages.data_penyakit dan forms.penyakit.
 */
class PenyakitController extends Controller
{
    public function index()
    {
        abort(501, 'Halaman Data Penyakit belum diimplementasi.');
    }

    public function create()
    {
        abort(501);
    }

    public function store(Request $request)
    {
        abort(501);
    }

    public function edit(string $id)
    {
        abort(501);
    }

    public function update(Request $request, string $id)
    {
        abort(501);
    }

    public function destroy(string $id)
    {
        abort(501);
    }
}
