<?php

namespace Tests\Feature;

use App\Models\Attachment;
use App\Models\DocumentVersion;
use App\Models\DownloadLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RpsWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_dosen_can_create_manage_and_submit_rps_before_review(): void
    {
        Storage::fake('public');

        $prodi = $this->createProdi('TI', 'Teknik Informatika');
        $dosen = $this->createUser('dosen', $prodi);
        $reviewer = $this->createUser('admin_prodi', $prodi);
        $mataKuliah = $this->createMataKuliah($prodi, ['nama_mk' => 'Rekayasa Perangkat Lunak']);

        $createResponse = $this->actingAs($dosen)->post(route('rps.store'), $this->validRpsPayload($mataKuliah->id, [
            'deskripsi' => 'RPS awal',
        ]));

        $createResponse->assertRedirect();

        $rps = \App\Models\Rps::firstOrFail();
        $this->assertSame('draft', $rps->status);
        $this->assertDatabaseCount('rps_details', 16);

        $this->actingAs($dosen)->put(route('rps.update', $rps), $this->validRpsPayload($mataKuliah->id, [
            'deskripsi' => 'RPS revisi internal',
        ]))->assertRedirect();

        $rps->refresh();
        $this->assertSame('RPS revisi internal', $rps->deskripsi);

        $this->actingAs($dosen)->post(route('versions.store', $rps), [
            'label' => 'Draft Internal',
            'catatan' => 'Snapshot sebelum submit',
        ])->assertRedirect();

        $version = DocumentVersion::firstOrFail();
        $this->assertSame('Draft Internal', $version->label);

        $this->actingAs($dosen)->post(route('attachments.store', $rps), [
            'file' => UploadedFile::fake()->image('lampiran.png'),
            'kategori' => 'modul',
        ])->assertRedirect();

        $attachment = Attachment::firstOrFail();
        Storage::disk('public')->assertExists($attachment->path_file);

        $this->actingAs($dosen)->get(route('attachments.download', $attachment))->assertOk();

        $this->actingAs($dosen)->post(route('rps.submit', $rps))->assertRedirect();
        $this->assertDatabaseHas('rps', ['id' => $rps->id, 'status' => 'diajukan']);

        $this->actingAs($reviewer)->post(route('rps.review', $rps), [
            'action' => 'approve',
            'catatan' => 'Dokumen sesuai.',
        ])->assertRedirect();

        $rps->refresh();
        $this->assertSame('disetujui', $rps->status);
        $this->assertNotNull($rps->approved_at);

        $this->actingAs($dosen)->post(route('rps.duplicate', $rps))->assertRedirect();
        $this->assertDatabaseCount('rps', 2);
        $this->assertDatabaseCount('rps_details', 32);

        $this->actingAs($dosen)->delete(route('attachments.destroy', $attachment))->assertRedirect();
        $this->assertDatabaseMissing('attachments', ['id' => $attachment->id]);
        Storage::disk('public')->assertMissing($attachment->path_file);
    }

    public function test_mahasiswa_can_download_approved_rps_from_own_prodi(): void
    {
        $prodi = $this->createProdi('TI', 'Teknik Informatika');
        $mahasiswa = $this->createUser('mahasiswa', $prodi);
        $dosen = $this->createUser('dosen', $prodi);
        $mataKuliah = $this->createMataKuliah($prodi, ['nama_mk' => 'Sistem Basis Data']);
        $rps = $this->createRps($dosen, $mataKuliah, ['status' => 'disetujui']);

        $response = $this->actingAs($mahasiswa)->get(route('export.rps.word', $rps));

        $response->assertOk();
        $this->assertDatabaseHas('download_logs', [
            'rps_id' => $rps->id,
            'user_id' => $mahasiswa->id,
        ]);

        $log = DownloadLog::firstOrFail();
        $this->assertSame($rps->id, $log->rps_id);
    }

    private function validRpsPayload(int $mataKuliahId, array $overrides = []): array
    {
        $details = [];

        for ($i = 1; $i <= 16; $i++) {
            $details[] = [
                'kemampuan_akhir' => "Kemampuan {$i}",
                'materi' => "Materi {$i}",
                'metode' => 'Diskusi',
                'waktu' => '100 menit',
                'pengalaman_belajar' => "Aktivitas {$i}",
                'indikator' => "Indikator {$i}",
                'kriteria' => "Kriteria {$i}",
                'bobot' => 6.25,
            ];
        }

        return array_merge([
            'mata_kuliah_id' => $mataKuliahId,
            'tahun_akademik' => '2026/2027',
            'semester' => 1,
            'deskripsi' => 'RPS pengujian workflow',
            'bahan_kajian' => 'Konsep inti',
            'metode_pembelajaran' => 'Project based learning',
            'media_pembelajaran' => 'LMS',
            'pengalaman_belajar' => 'Studi kasus',
            'kriteria_penilaian' => 'Rubrik terstruktur',
            'bobot_penilaian' => '100%',
            'referensi_utama' => 'Buku ajar utama',
            'referensi_pendukung' => 'Jurnal pendukung',
            'details' => $details,
        ], $overrides);
    }
}
