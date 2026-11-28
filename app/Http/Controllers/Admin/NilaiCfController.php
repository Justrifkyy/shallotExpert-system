<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * TODO: CRUD Nilai CF. Lihat docs -> pages.nilai_cf dan forms.nilai_cf.
 */
class NilaiCfController extends Controller
{
    public function index()
    {
        abort(501, 'Halaman Nilai CF belum diimplementasi.');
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
