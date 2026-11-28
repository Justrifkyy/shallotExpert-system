<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * TODO: CRUD Data Aturan. Lihat docs -> pages.data_aturan dan forms.aturan.
 */
class AturanController extends Controller
{
    public function index()
    {
        abort(501, 'Halaman Data Aturan belum diimplementasi.');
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
