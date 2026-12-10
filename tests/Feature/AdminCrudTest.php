<?php

namespace Tests\Feature;

use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\HasilDiagnosis;
use App\Models\Konsultasi;
use App\Models\NilaiCf;
use App\Models\Penyakit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        config(['diagnosa.admin.password' => 'rahasia-uji-123']);
        $this->seed();
        $this->admin = User::where('username', 'admin')->firstOrFail();
    }

    public function test_semua_halaman_index_create_dan_edit_admin_dapat_dibuka(): void
    {
        $p1 = Penyakit::where('kode', 'P1')->firstOrFail();
        $g1 = Gejala::where('kode', 'G1')->firstOrFail();
        $r1 = Aturan::where('kode', 'R1')->firstOrFail();

        $this->actingAs($this->admin)->get(route('admin.penyakit.index'))->assertOk()->assertSee('Data Penyakit');
        $this->actingAs($this->admin)->get(route('admin.penyakit.create'))->assertOk()->assertSee('Tambah Data Penyakit');
        $this->actingAs($this->admin)->get(route('admin.penyakit.edit', $p1))->assertOk()->assertSee('Bercak Ungu');

        $this->actingAs($this->admin)->get(route('admin.gejala.index'))->assertOk()->assertSee('Data Gejala');
        $this->actingAs($this->admin)->get(route('admin.gejala.create'))->assertOk()->assertSee('Tambah Data Gejala');
        $this->actingAs($this->admin)->get(route('admin.gejala.edit', $g1))->assertOk()->assertSee('Bintik-bintik putih');

        $this->actingAs($this->admin)->get(route('admin.aturan.index'))->assertOk()->assertSee('Data Aturan (Rule)');
        $this->actingAs($this->admin)->get(route('admin.aturan.create'))->assertOk()->assertSee('Tambah Data Aturan');
        $this->actingAs($this->admin)->get(route('admin.aturan.edit', $r1))->assertOk()->assertSee('IF G3 AND G1 THEN P1');

        $this->actingAs($this->admin)->get(route('admin.nilai-cf.index'))->assertOk()->assertSee('Kelola Nilai CF');
        $this->actingAs($this->admin)->get(route('admin.nilai-cf.create'))->assertOk()->assertSee('Tambah / Atur Nilai CF');
        $this->actingAs($this->admin)->get(route('admin.nilai-cf.edit', $g1))->assertOk()->assertSee('Ubah Nilai CF untuk G1');
    }

    /**
     * BB04: CRUD penyakit (tambah, ubah, hapus data valid -> data tersimpan, berubah, terhapus; toast sukses)
     */
    public function test_bb04_crud_penyakit_lengkap_dan_proteksi_hapus_riwayat(): void
    {
        // 1. Tambah Penyakit
        $this->actingAs($this->admin)
            ->post(route('admin.penyakit.store'), [
                'kode' => 'P7',
                'nama' => 'Busuk Daun Uji',
                'nama_ilmiah' => 'Botrytis allii',
                'deskripsi' => 'Deskripsi singkat penyakit uji.',
                'penyebab' => 'Jamur Botrytis allii',
                'solusi' => 'Semprot fungisida sesuai dosis anjuran.',
            ])
            ->assertRedirect(route('admin.penyakit.index'))
            ->assertSessionHas('status', 'Data berhasil disimpan.');

        $p7 = Penyakit::where('kode', 'P7')->firstOrFail();
        $this->assertSame('Busuk Daun Uji', $p7->nama);

        // 2. Ubah Penyakit
        $this->actingAs($this->admin)
            ->put(route('admin.penyakit.update', $p7), [
                'kode' => 'P7',
                'nama' => 'Busuk Daun Uji Baru',
                'nama_ilmiah' => 'Botrytis squamosa',
                'deskripsi' => 'Deskripsi diperbarui.',
                'penyebab' => 'Jamur Botrytis squamosa',
                'solusi' => 'Sanitasi lahan dan fungisida.',
            ])
            ->assertRedirect(route('admin.penyakit.index'))
            ->assertSessionHas('status', 'Data berhasil diperbarui.');

        $this->assertSame('Busuk Daun Uji Baru', $p7->fresh()->nama);

        // 3. Proteksi hapus jika sudah dipakai di hasil_diagnosis
        $konsultasi = Konsultasi::create();
        HasilDiagnosis::create([
            'konsultasi_id' => $konsultasi->id,
            'penyakit_id' => $p7->id,
            'nilai_cf' => 0.8,
            'persentase' => 80.0,
            'is_utama' => true,
            'rule_terpenuhi' => ['R99'],
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.penyakit.destroy', $p7))
            ->assertRedirect(route('admin.penyakit.index'))
            ->assertSessionHas('error', 'Penyakit sudah dipakai pada riwayat konsultasi.');

        $this->assertDatabaseHas('penyakit', ['id' => $p7->id]);

        // 4. Hapus berhasil setelah tidak dipakai di hasil_diagnosis
        $konsultasi->delete();

        $this->actingAs($this->admin)
            ->delete(route('admin.penyakit.destroy', $p7))
            ->assertRedirect(route('admin.penyakit.index'))
            ->assertSessionHas('status', 'Data berhasil dihapus.');

        $this->assertDatabaseMissing('penyakit', ['id' => $p7->id]);
    }

    /**
     * BB05: CRUD gejala (kode duplikat ditolak, tambah/ubah/hapus valid, proteksi hapus jika dipakai)
     */
    public function test_bb05_crud_gejala_dan_tolak_kode_duplikat(): void
    {
        // Kode duplikat G1 ditolak
        $this->actingAs($this->admin)
            ->from(route('admin.gejala.create'))
            ->post(route('admin.gejala.store'), [
                'kode' => 'G1',
                'nama' => 'Gejala Duplikat',
            ])
            ->assertRedirect(route('admin.gejala.create'))
            ->assertSessionHasErrors(['kode' => 'Kode sudah dipakai.']);

        // Tambah G14 valid
        $this->actingAs($this->admin)
            ->post(route('admin.gejala.store'), [
                'kode' => 'G14',
                'nama' => 'Ujung daun melengkung',
                'pertanyaan' => 'Apakah ujung daun tampak melengkung?',
            ])
            ->assertRedirect(route('admin.gejala.index'))
            ->assertSessionHas('status', 'Data berhasil disimpan.');

        $g14 = Gejala::where('kode', 'G14')->firstOrFail();

        // Ubah G14
        $this->actingAs($this->admin)
            ->put(route('admin.gejala.update', $g14), [
                'kode' => 'G14',
                'nama' => 'Ujung daun melengkung parah',
                'pertanyaan' => 'Apakah ujung daun melengkung parah?',
            ])
            ->assertRedirect(route('admin.gejala.index'))
            ->assertSessionHas('status', 'Data berhasil diperbarui.');

        $this->assertSame('Ujung daun melengkung parah', $g14->fresh()->nama);

        // Hapus G14 (belum dipakai di rule/CF) -> berhasil
        $this->actingAs($this->admin)
            ->delete(route('admin.gejala.destroy', $g14))
            ->assertRedirect(route('admin.gejala.index'))
            ->assertSessionHas('status', 'Data berhasil dihapus.');

        $this->assertDatabaseMissing('gejala', ['id' => $g14->id]);

        // Hapus G1 (masih dipakai di aturan dan nilai_cf) -> ditolak
        $g1 = Gejala::where('kode', 'G1')->firstOrFail();
        $this->actingAs($this->admin)
            ->delete(route('admin.gejala.destroy', $g1))
            ->assertRedirect(route('admin.gejala.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('gejala', ['id' => $g1->id]);
    }

    /**
     * BB06: CRUD aturan (rule dengan 1 gejala ditolak, duplikat ditolak, CRUD 2+ gejala berhasil)
     */
    public function test_bb06_crud_aturan_dan_validasi_minimal_dua_gejala(): void
    {
        $p1 = Penyakit::where('kode', 'P1')->firstOrFail();
        $g1 = Gejala::where('kode', 'G1')->firstOrFail();
        $g2 = Gejala::where('kode', 'G2')->firstOrFail();
        $g3 = Gejala::where('kode', 'G3')->firstOrFail();

        // 1. Rule dengan 1 gejala -> ditolak
        $this->actingAs($this->admin)
            ->from(route('admin.aturan.create'))
            ->post(route('admin.aturan.store'), [
                'kode' => 'R88',
                'penyakit_id' => $p1->id,
                'bobot' => '0.6',
                'gejala_ids' => [$g3->id],
            ])
            ->assertRedirect(route('admin.aturan.create'))
            ->assertSessionHasErrors(['gejala_ids' => 'Pilih minimal 2 gejala.']);

        // 2. Rule duplikat (G3 + G1 -> P1 sudah ada di R1) -> ditolak
        $this->actingAs($this->admin)
            ->from(route('admin.aturan.create'))
            ->post(route('admin.aturan.store'), [
                'kode' => 'R88',
                'penyakit_id' => $p1->id,
                'bobot' => '0.6',
                'gejala_ids' => [$g1->id, $g3->id],
            ])
            ->assertRedirect(route('admin.aturan.create'))
            ->assertSessionHasErrors(['gejala_ids' => 'Aturan dengan kombinasi gejala dan penyakit yang sama sudah ada.']);

        // 3. Tambah rule baru valid (otomatis kode R88 bila kosong)
        $this->actingAs($this->admin)
            ->post(route('admin.aturan.store'), [
                'kode' => '',
                'penyakit_id' => $p1->id,
                'bobot' => '0.7',
                'gejala_ids' => [$g1->id, $g2->id],
            ])
            ->assertRedirect(route('admin.aturan.index'))
            ->assertSessionHas('status', 'Data berhasil disimpan.');

        $r88 = Aturan::with(['gejala', 'penyakit'])->where('kode', 'R88')->firstOrFail();
        $this->assertSame('IF G1 AND G2 THEN P1', $r88->rumus);
        $this->assertEqualsWithDelta(0.7, $r88->bobot, 1e-4);

        // 4. Ubah rule R88 menjadi 3 gejala (yang belum ada di 87 rule) + ubah bobot
        $g11 = Gejala::where('kode', 'G11')->firstOrFail();
        $this->actingAs($this->admin)
            ->put(route('admin.aturan.update', $r88), [
                'kode' => 'R88',
                'penyakit_id' => $p1->id,
                'bobot' => '0.8',
                'gejala_ids' => [$g1->id, $g2->id, $g11->id],
            ])
            ->assertRedirect(route('admin.aturan.index'))
            ->assertSessionHas('status', 'Data berhasil diperbarui.');

        $r88Fresh = $r88->fresh(['gejala', 'penyakit']);
        $this->assertSame('IF G1 AND G2 AND G11 THEN P1', $r88Fresh->rumus);
        $this->assertEqualsWithDelta(0.8, $r88Fresh->bobot, 1e-4);

        // 5. Hapus rule R88
        $this->actingAs($this->admin)
            ->delete(route('admin.aturan.destroy', $r88))
            ->assertRedirect(route('admin.aturan.index'))
            ->assertSessionHas('status', 'Data berhasil dihapus.');

        $this->assertDatabaseMissing('aturan', ['id' => $r88->id]);
    }

    /**
     * BB07: Ubah nilai CF (mb 0,9 md 0,3 -> cf_pakar tampil 0,6 dan tersimpan)
     */
    public function test_bb07_ubah_nilai_cf_dan_validasi_mb_md(): void
    {
        $g3 = Gejala::where('kode', 'G3')->firstOrFail();
        $p1 = Penyakit::where('kode', 'P1')->firstOrFail();
        $p2 = Penyakit::where('kode', 'P2')->firstOrFail();

        // 1. Tolak bila MB < MD (CF negatif)
        $this->actingAs($this->admin)
            ->from(route('admin.nilai-cf.edit', $g3))
            ->put(route('admin.nilai-cf.update', $g3), [
                'nilai' => [
                    $p1->id => ['mb' => '0.2', 'md' => '0.5'],
                ],
            ])
            ->assertRedirect(route('admin.nilai-cf.edit', $g3))
            ->assertSessionHasErrors(["nilai.{$p1->id}.mb" => 'MB harus lebih besar atau sama dengan MD.']);

        // 2. Update MB=0.9, MD=0.3 untuk G3-P1 -> cf_pakar = 0.6
        $this->actingAs($this->admin)
            ->put(route('admin.nilai-cf.update', $g3), [
                'nilai' => [
                    $p1->id => ['mb' => '0.9', 'md' => '0.3'],
                    $p2->id => ['mb' => '0.2', 'md' => '0'],
                ],
            ])
            ->assertRedirect(route('admin.nilai-cf.index'))
            ->assertSessionHas('status', 'Data berhasil diperbarui.');

        $nilai = NilaiCf::where('gejala_id', $g3->id)->where('penyakit_id', $p1->id)->firstOrFail();
        $this->assertEqualsWithDelta(0.9, $nilai->mb, 1e-4);
        $this->assertEqualsWithDelta(0.3, $nilai->md, 1e-4);
        $this->assertEqualsWithDelta(0.6, $nilai->cf_pakar, 1e-4);

        $this->actingAs($this->admin)
            ->get(route('admin.nilai-cf.index'))
            ->assertOk()
            ->assertSee('0.6');
    }

    public function test_admin_dapat_mengatur_rule_toggle_bobot_cepat_dan_filter(): void
    {
        $r1 = Aturan::where('kode', 'R1')->firstOrFail();
        $p1 = Penyakit::where('kode', 'P1')->firstOrFail();

        // 1. Toggle nonaktifkan R1 -> R1 menjadi nonaktif dan tidak ikut Forward Chaining
        $this->actingAs($this->admin)
            ->patch(route('admin.aturan.toggle', $r1))
            ->assertRedirect()
            ->assertSessionHas('status', 'Aturan R1 berhasil dinonaktifkan.');

        $this->assertFalse($r1->fresh()->is_active);

        $g3 = Gejala::where('kode', 'G3')->value('id');
        $g1 = Gejala::where('kode', 'G1')->value('id');
        $fired = app(\App\Services\ForwardChainingService::class)->match([$g3, $g1]);
        $this->assertNotContains('R1', array_column($fired, 'aturan'));

        // 2. Filter status nonaktif hanya menampilkan R1
        $this->actingAs($this->admin)
            ->get(route('admin.aturan.index', ['status' => 'nonaktif', 'penyakit' => $p1->id]))
            ->assertOk()
            ->assertSee('R1');

        // 3. Ubah bobot cepat via inline endpoint
        $this->actingAs($this->admin)
            ->patch(route('admin.aturan.bobot', $r1), ['bobot' => '0.9'])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertEqualsWithDelta(0.9, $r1->fresh()->bobot, 1e-4);

        // 4. Aktifkan semua -> R1 aktif kembali
        $this->actingAs($this->admin)
            ->post(route('admin.aturan.aktifkan-semua'))
            ->assertRedirect()
            ->assertSessionHas('status', 'Semua aturan berhasil diaktifkan.');

        $this->assertTrue($r1->fresh()->is_active);
    }

    public function test_upload_foto_gejala_dan_penyakit_via_cloudinary_api(): void
    {
        config([
            'services.cloudinary.cloud_name' => 'demo-cloud',
            'services.cloudinary.api_key' => '123456',
            'services.cloudinary.api_secret' => 'rahasia',
            'services.cloudinary.folder' => 'sistem-pakar-bawang',
        ]);

        \Illuminate\Support\Facades\Http::fake([
            'https://api.cloudinary.com/v1_1/demo-cloud/image/upload' => \Illuminate\Support\Facades\Http::response([
                'secure_url' => 'https://res.cloudinary.com/demo-cloud/image/upload/v123/sistem-pakar-bawang/gejala/sample.webp',
            ], 200),
        ]);

        $file = \Illuminate\Http\UploadedFile::fake()->image('bercak.png', 200, 200);
        $g1 = Gejala::where('kode', 'G1')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.gejala.update', $g1), [
                'kode' => 'G1',
                'nama' => $g1->nama,
                'pertanyaan' => $g1->pertanyaan,
                'foto' => $file,
            ])
            ->assertRedirect(route('admin.gejala.index'))
            ->assertSessionHas('status', 'Data berhasil diperbarui.');

        $expectedUrl = 'https://res.cloudinary.com/demo-cloud/image/upload/f_auto,q_auto/v123/sistem-pakar-bawang/gejala/sample.webp';
        $this->assertSame($expectedUrl, $g1->fresh()->foto);
        $this->assertSame($expectedUrl, $g1->fresh()->foto_url);
    }
}
