<?php

namespace Tests\Feature;

use App\Models\Dosen;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_dosen_cannot_use_reviewer_approval_endpoint(): void
    {
        $prodi = $this->createProdi('TI', 'Teknik Informatika');
        $dosen = $this->createUser('dosen', $prodi);
        $mataKuliah = $this->createMataKuliah($prodi);
        $rps = $this->createRps($dosen, $mataKuliah, ['status' => 'diajukan']);

        $response = $this->actingAs($dosen)->post(route('approval.approve', $rps), [
            'aksi' => 'approve',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseHas('rps', ['id' => $rps->id, 'status' => 'diajukan']);
    }

    public function test_admin_prodi_cannot_review_other_prodi_rps(): void
    {
        $prodiTi = $this->createProdi('TI', 'Teknik Informatika');
        $prodiMi = $this->createProdi('MI', 'Manajemen Informatika');
        $adminTi = $this->createUser('admin_prodi', $prodiTi);
        $dosenMi = $this->createUser('dosen', $prodiMi);
        $mataKuliahMi = $this->createMataKuliah($prodiMi);
        $rpsMi = $this->createRps($dosenMi, $mataKuliahMi, ['status' => 'diajukan']);

        $response = $this->actingAs($adminTi)->post(route('rps.review', $rpsMi), [
            'action' => 'approve',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseHas('rps', ['id' => $rpsMi->id, 'status' => 'diajukan']);
    }

    public function test_admin_prodi_cannot_create_dosen_for_other_prodi(): void
    {
        $prodiTi = $this->createProdi('TI', 'Teknik Informatika');
        $prodiMi = $this->createProdi('MI', 'Manajemen Informatika');
        $adminTi = $this->createUser('admin_prodi', $prodiTi);

        $response = $this->actingAs($adminTi)->post(route('dosen.store'), [
            'nidn' => '1987001',
            'nama_dosen' => 'Dosen Lintas Prodi',
            'gelar' => 'M.Kom.',
            'email' => 'lintas@example.test',
            'password' => 'password123',
            'prodi_id' => $prodiMi->id,
        ]);

        $response->assertRedirect(route('dosen.index'));

        $created = Dosen::where('nidn', '1987001')->firstOrFail();
        $this->assertSame($prodiTi->id, $created->prodi_id);
        $this->assertSame($prodiTi->id, $created->user->prodi_id);
    }

    public function test_public_verification_only_shows_approved_rps(): void
    {
        $prodi = $this->createProdi('TI', 'Teknik Informatika');
        $dosen = $this->createUser('dosen', $prodi);
        $mataKuliah = $this->createMataKuliah($prodi);
        $rps = $this->createRps($dosen, $mataKuliah, [
            'kode_rps' => 'RPS-VERIFY-001',
            'status' => 'draft',
        ]);

        $response = $this->get(route('rps.verify', ['kode' => $rps->kode_rps]));

        $response->assertOk();
        $response->assertSee('tidak ditemukan dalam sistem');
    }

    public function test_mahasiswa_dashboard_only_shows_approved_rps_from_own_prodi(): void
    {
        $prodiTi = $this->createProdi('TI', 'Teknik Informatika');
        $prodiMi = $this->createProdi('MI', 'Manajemen Informatika');

        $mahasiswaTi = $this->createUser('mahasiswa', $prodiTi);
        $dosenTi = $this->createUser('dosen', $prodiTi);
        $dosenMi = $this->createUser('dosen', $prodiMi);
        $mkTi = $this->createMataKuliah($prodiTi, ['nama_mk' => 'Basis Data TI']);
        $mkMi = $this->createMataKuliah($prodiMi, ['nama_mk' => 'Jaringan MI']);

        $this->createRps($dosenTi, $mkTi, ['status' => 'disetujui']);
        $this->createRps($dosenMi, $mkMi, ['status' => 'disetujui']);

        $response = $this->actingAs($mahasiswaTi)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Basis Data TI');
        $response->assertDontSee('Jaringan MI');
    }

    public function test_mahasiswa_dashboard_search_filters_results_within_own_prodi(): void
    {
        $prodi = $this->createProdi('TI', 'Teknik Informatika');
        $mahasiswa = $this->createUser('mahasiswa', $prodi);
        $dosen = $this->createUser('dosen', $prodi, ['name' => 'Dosen Pencarian']);

        $mkBasisData = $this->createMataKuliah($prodi, ['nama_mk' => 'Basis Data']);
        $mkPemrograman = $this->createMataKuliah($prodi, ['nama_mk' => 'Pemrograman Web']);

        $this->createRps($dosen, $mkBasisData, ['status' => 'disetujui']);
        $this->createRps($dosen, $mkPemrograman, ['status' => 'disetujui']);

        $response = $this->actingAs($mahasiswa)->get(route('dashboard', ['search' => 'Basis']));

        $response->assertOk();
        $response->assertSee('Basis Data');
        $response->assertDontSee('Pemrograman Web');
    }
}
