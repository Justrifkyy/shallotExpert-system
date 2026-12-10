<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AturanRequest;
use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\NilaiCf;
use App\Models\Penyakit;
use Database\Seeders\AturanSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AturanController extends Controller
{
    public function index(Request $request)
    {
        $penyakitId = $request->integer('penyakit') ?: null;
        $gejalaId = $request->integer('gejala') ?: null;
        $status = $request->string('status')->toString();
        $search = trim($request->string('q')->toString());

        $query = Aturan::query()
            ->with(['gejala', 'penyakit'])
            ->when($penyakitId, fn ($q) => $q->where('penyakit_id', $penyakitId))
            ->when($gejalaId, fn ($q) => $q->whereHas('gejala', fn ($gq) => $gq->where('gejala.id', $gejalaId)))
            ->when($status === 'aktif', fn ($q) => $q->where('is_active', true))
            ->when($status === 'nonaktif', fn ($q) => $q->where('is_active', false))
            ->when($search !== '', function ($q) use ($search) {
                $like = '%'.$search.'%';
                $q->where(function ($sub) use ($like) {
                    $sub->where('kode', 'like', $like)
                        ->orWhereHas('penyakit', fn ($pq) => $pq->where('kode', 'like', $like)->orWhere('nama', 'like', $like))
                        ->orWhereHas('gejala', fn ($gq) => $gq->where('kode', 'like', $like)->orWhere('nama', 'like', $like));
                });
            })
            ->urut();

        $totalAturan = Aturan::count();
        $totalAktif = Aturan::where('is_active', true)->count();

        return view('admin.aturan.index', [
            'aturan' => $query->paginate(15)->withQueryString(),
            'penyakitList' => Penyakit::withCount('aturan')->urut()->get(),
            'gejalaList' => Gejala::urut()->get(),
            'totalAturan' => $totalAturan,
            'totalAktif' => $totalAktif,
            'totalNonaktif' => $totalAturan - $totalAktif,
            'filters' => [
                'penyakit' => $penyakitId,
                'gejala' => $gejalaId,
                'status' => $status,
                'q' => $search,
            ],
        ]);
    }

    public function create()
    {
        return view('admin.aturan.create', [
            'nextKode' => $this->generateNextKode(),
            'gejala' => Gejala::urut()->get(),
            'penyakit' => Penyakit::urut()->get(),
        ]);
    }

    public function store(AturanRequest $request)
    {
        $validated = $request->validated();
        $kode = ! empty($validated['kode']) ? $validated['kode'] : $this->generateNextKode();
        $gejalaIds = array_values(array_map('intval', $validated['gejala_ids']));
        $bobot = isset($validated['bobot']) && $validated['bobot'] !== ''
            ? round((float) $validated['bobot'], 2)
            : 0.60;
        $isActive = $request->has('is_active') ? $request->boolean('is_active') : true;

        DB::transaction(function () use ($kode, $validated, $gejalaIds, $bobot, $isActive) {
            $aturan = Aturan::create([
                'kode' => $kode,
                'penyakit_id' => $validated['penyakit_id'],
                'bobot' => $bobot,
                'is_active' => $isActive,
            ]);

            foreach ($gejalaIds as $gejalaId) {
                $aturan->gejala()->attach($gejalaId);
            }
        });

        $warning = $this->checkMissingCfWarning((int) $validated['penyakit_id'], $gejalaIds);

        return redirect()
            ->route('admin.aturan.index')
            ->with('status', 'Data berhasil disimpan.')
            ->with('warning', $warning);
    }

    public function edit(Aturan $aturan)
    {
        $aturan->load(['gejala', 'penyakit']);

        return view('admin.aturan.edit', [
            'aturan' => $aturan,
            'gejala' => Gejala::urut()->get(),
            'penyakit' => Penyakit::urut()->get(),
        ]);
    }

    public function update(AturanRequest $request, Aturan $aturan)
    {
        $validated = $request->validated();
        $kode = ! empty($validated['kode']) ? $validated['kode'] : $aturan->kode;
        $gejalaIds = array_values(array_map('intval', $validated['gejala_ids']));
        $bobot = isset($validated['bobot']) && $validated['bobot'] !== ''
            ? round((float) $validated['bobot'], 2)
            : (float) ($aturan->bobot ?? 0.60);
        $isActive = $request->has('is_active') ? $request->boolean('is_active') : (bool) $aturan->is_active;

        DB::transaction(function () use ($aturan, $kode, $validated, $gejalaIds, $bobot, $isActive) {
            $aturan->update([
                'kode' => $kode,
                'penyakit_id' => $validated['penyakit_id'],
                'bobot' => $bobot,
                'is_active' => $isActive,
            ]);

            $aturan->gejala()->detach();
            foreach ($gejalaIds as $gejalaId) {
                $aturan->gejala()->attach($gejalaId);
            }
        });

        $warning = $this->checkMissingCfWarning((int) $validated['penyakit_id'], $gejalaIds);

        return redirect()
            ->route('admin.aturan.index')
            ->with('status', 'Data berhasil diperbarui.')
            ->with('warning', $warning);
    }

    public function toggle(Aturan $aturan)
    {
        $aturan->update(['is_active' => ! $aturan->is_active]);

        $label = $aturan->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('status', "Aturan {$aturan->kode} berhasil {$label}.");
    }

    public function updateBobot(Request $request, Aturan $aturan)
    {
        $validated = $request->validate([
            'bobot' => ['required', 'numeric', 'min:0.1', 'max:1'],
        ], [
            'bobot.required' => 'Bobot aturan wajib diisi.',
            'bobot.numeric' => 'Bobot aturan harus berupa angka.',
            'bobot.min' => 'Bobot aturan minimal 0,1.',
            'bobot.max' => 'Bobot aturan maksimal 1,0.',
        ]);

        $aturan->update([
            'bobot' => round((float) $validated['bobot'], 2),
        ]);

        return back()->with('status', "Bobot aturan {$aturan->kode} diperbarui menjadi ".number_format((float) $aturan->bobot, 1, ',', '.').'.');
    }

    public function aktifkanSemua()
    {
        Aturan::query()->update(['is_active' => true]);

        return back()->with('status', 'Semua aturan berhasil diaktifkan.');
    }

    public function resetDefault()
    {
        app(AturanSeeder::class)->run();
        Aturan::query()->update(['is_active' => true]);

        return redirect()
            ->route('admin.aturan.index')
            ->with('status', 'Aturan berhasil dikembalikan ke 87 rule default.');
    }

    public function destroy(Aturan $aturan)
    {
        $aturan->delete();

        return redirect()
            ->route('admin.aturan.index')
            ->with('status', 'Data berhasil dihapus.');
    }

    protected function generateNextKode(): string
    {
        $maxNum = Aturan::pluck('kode')
            ->map(fn (string $k) => (int) preg_replace('/\D+/', '', $k))
            ->max() ?? 0;

        return 'R'.($maxNum + 1);
    }

    /**
     * @param  array<int,int>  $gejalaIds
     */
    protected function checkMissingCfWarning(int $penyakitId, array $gejalaIds): ?string
    {
        $existingGejalaIds = NilaiCf::query()
            ->where('penyakit_id', $penyakitId)
            ->whereIn('gejala_id', $gejalaIds)
            ->pluck('gejala_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $missingIds = array_diff($gejalaIds, $existingGejalaIds);
        if ($missingIds === []) {
            return null;
        }

        $missingKode = Gejala::whereIn('id', $missingIds)->urut()->pluck('kode')->implode(', ');
        $penyakit = Penyakit::find($penyakitId);
        $namaPenyakit = $penyakit ? "{$penyakit->kode} ({$penyakit->nama})" : '';

        return "Peringatan: gejala {$missingKode} belum punya nilai CF untuk {$namaPenyakit}. Tambahkan di menu Nilai CF.";
    }
}

