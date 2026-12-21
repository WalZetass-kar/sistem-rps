<?php

namespace Tests\Feature;

use App\Models\Cpl;
use App\Models\Cpmk;
use App\Models\DocumentVersion;
use App\Models\Kurikulum;
use App\Models\RpsDetail;
use App\Models\SubCpmk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VersionRestoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_restoring_version_recovers_rps_content_details_and_relations(): void
    {
        $prodi = $this->createProdi('TI', 'Teknik Informatika');
        $dosen = $this->createUser('dosen', $prodi);
        $mataKuliah = $this->createMataKuliah($prodi);
        $kurikulum = Kurikulum::create([
            'kode_kurikulum' => 'K2026',
            'nama_kurikulum' => 'Kurikulum 2026',
            'tahun' => 2026,
            'prodi_id' => $prodi->id,
            'status' => 'aktif',
        ]);
        $cpl = Cpl::create([
            'kode_cpl' => 'CPL-1',
            'deskripsi' => 'CPL awal',
            'prodi_id' => $prodi->id,
            'kurikulum_id' => $kurikulum->id,
        ]);
        $cpmk = Cpmk::create([
            'kode_cpmk' => 'CPMK-1',
            'deskripsi' => 'CPMK awal',
            'mata_kuliah_id' => $mataKuliah->id,
            'cpl_id' => $cpl->id,
        ]);
        $subCpmk = SubCpmk::create([
            'kode_sub_cpmk' => 'SUB-1',
            'deskripsi' => 'Sub CPMK awal',
            'cpmk_id' => $cpmk->id,
        ]);

        $rps = $this->createRps($dosen, $mataKuliah, [
            'kurikulum_id' => $kurikulum->id,
            'status' => 'draft',
            'deskripsi' => 'Versi awal',
            'bahan_kajian' => 'Bahan awal',
        ]);
        RpsDetail::create([
            'rps_id' => $rps->id,
            'pertemuan_ke' => 1,
            'kemampuan_akhir' => 'Kemampuan awal',
            'materi' => 'Materi awal',
        ]);
        $rps->cpls()->sync([$cpl->id]);
        $rps->cpmks()->sync([$cpmk->id]);
        $rps->subCpmks()->sync([$subCpmk->id]);

        $version = DocumentVersion::create([
            'rps_id' => $rps->id,
            'user_id' => $dosen->id,
            'versi' => 1,
            'label' => 'v1',
            'snapshot_data' => $rps->fresh()->makeVersionSnapshot(),
        ]);

        $rps->update([
            'deskripsi' => 'Versi berubah',
            'bahan_kajian' => 'Bahan berubah',
        ]);
        $rps->details()->delete();
        RpsDetail::create([
            'rps_id' => $rps->id,
            'pertemuan_ke' => 1,
            'kemampuan_akhir' => 'Kemampuan berubah',
            'materi' => 'Materi berubah',
        ]);
        $rps->cpls()->sync([]);
        $rps->cpmks()->sync([]);
        $rps->subCpmks()->sync([]);

        $response = $this->actingAs($dosen)->post(route('versions.restore', $version));

        $response->assertRedirect();
        $rps->refresh();
        $rps->load(['details', 'cpls', 'cpmks', 'subCpmks']);

        $this->assertSame('Versi awal', $rps->deskripsi);
        $this->assertSame('Bahan awal', $rps->bahan_kajian);
        $this->assertSame('Materi awal', $rps->details->first()->materi);
        $this->assertSame([$cpl->id], $rps->cpls->pluck('id')->all());
        $this->assertSame([$cpmk->id], $rps->cpmks->pluck('id')->all());
        $this->assertSame([$subCpmk->id], $rps->subCpmks->pluck('id')->all());
    }
}
