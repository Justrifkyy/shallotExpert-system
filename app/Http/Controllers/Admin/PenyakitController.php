<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PenyakitRequest;
use App\Models\Penyakit;
use App\Services\CloudinaryService;
use Throwable;

class PenyakitController extends Controller
{
    public function __construct(protected CloudinaryService $cloudinary)
    {
    }

    public function index()
    {
        return view('admin.penyakit.index', [
            'penyakit' => Penyakit::urut()->get(),
        ]);
    }

    public function create()
    {
        $maxNum = Penyakit::pluck('kode')
            ->map(fn (string $k) => (int) preg_replace('/\D+/', '', $k))
            ->max() ?? 0;

        return view('admin.penyakit.create', [
            'nextKode' => 'P'.($maxNum + 1),
        ]);
    }

    public function store(PenyakitRequest $request)
    {
        $data = $request->safe()->except(['foto']);

        if ($request->hasFile('foto')) {
            try {
                $data['foto'] = $this->cloudinary->uploadImage($request->file('foto'), 'penyakit');
            } catch (Throwable $e) {
                return back()->withInput()->withErrors(['foto' => $e->getMessage()]);
            }
        }

        Penyakit::create($data);

        return redirect()
            ->route('admin.penyakit.index')
            ->with('status', 'Data berhasil disimpan.');
    }

    public function edit(Penyakit $penyakit)
    {
        return view('admin.penyakit.edit', [
            'penyakit' => $penyakit,
        ]);
    }

    public function update(PenyakitRequest $request, Penyakit $penyakit)
    {
        $data = $request->safe()->except(['foto']);

        if ($request->hasFile('foto')) {
            try {
                $data['foto'] = $this->cloudinary->uploadImage($request->file('foto'), 'penyakit');
            } catch (Throwable $e) {
                return back()->withInput()->withErrors(['foto' => $e->getMessage()]);
            }
        }

        $penyakit->update($data);

        return redirect()
            ->route('admin.penyakit.index')
            ->with('status', 'Data berhasil diperbarui.');
    }

    public function destroy(Penyakit $penyakit)
    {
        if ($penyakit->hasilDiagnosis()->exists()) {
            return redirect()
                ->route('admin.penyakit.index')
                ->with('error', 'Penyakit sudah dipakai pada riwayat konsultasi.');
        }

        $penyakit->delete();

        return redirect()
            ->route('admin.penyakit.index')
            ->with('status', 'Data berhasil dihapus.');
    }
}

