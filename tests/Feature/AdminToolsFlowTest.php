<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\ApprovalStep;
use App\Models\DigitalSignature;
use App\Models\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminToolsFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_manage_academic_year_and_approval_steps(): void
    {
        $admin = $this->createUser('super_admin');

        $this->actingAs($admin)->post(route('academic-year.store'), [
            'nama_tahun' => '2026/2027',
            'semester' => 'ganjil',
            'tanggal_mulai' => '2026-08-01',
            'tanggal_selesai' => '2026-12-31',
        ])->assertRedirect();

        $year = AcademicYear::firstOrFail();
        $this->assertFalse($year->status_aktif);

        $this->actingAs($admin)->patch(route('academic-year.set-aktif', $year))->assertRedirect();
        $this->assertDatabaseHas('academic_years', ['id' => $year->id, 'status_aktif' => true]);

        $this->actingAs($admin)->post(route('approval.steps.store'), [
            'nama_step' => 'Review QA Akademik',
            'role_required' => 'admin_prodi',
            'urutan' => 3,
        ])->assertRedirect();

        $step = ApprovalStep::where('nama_step', 'Review QA Akademik')->firstOrFail();
        $this->assertSame('admin_prodi', $step->role_required);

        $this->actingAs($admin)->delete(route('approval.steps.destroy', $step))->assertRedirect();
        $this->assertDatabaseMissing('approval_steps', ['id' => $step->id]);

        $this->actingAs($admin)->delete(route('academic-year.destroy', $year))->assertRedirect();
        $this->assertDatabaseMissing('academic_years', ['id' => $year->id]);
    }

    public function test_user_can_upload_and_delete_digital_signature(): void
    {
        Storage::fake('public');

        $dosen = $this->createUser('dosen', $this->createProdi('TI', 'Teknik Informatika'));

        $this->actingAs($dosen)->post(route('signature.store'), [
            'file_ttd' => UploadedFile::fake()->image('signature.png'),
        ])->assertRedirect();

        $signature = DigitalSignature::firstOrFail();
        Storage::disk('public')->assertExists($signature->file_ttd);

        $this->actingAs($dosen)->delete(route('signature.destroy'))->assertRedirect();
        $this->assertDatabaseMissing('digital_signatures', ['id' => $signature->id]);
        Storage::disk('public')->assertMissing($signature->file_ttd);
    }

    public function test_super_admin_can_update_and_reset_theme(): void
    {
        Storage::fake('public');

        $admin = $this->createUser('super_admin');

        $this->actingAs($admin)->put(route('theme.update'), [
            'primary_color' => '#112233',
            'secondary_color' => '#445566',
            'font_family' => 'Inter',
            'footer_text' => 'Footer test',
            'dark_mode' => '1',
            'logo' => UploadedFile::fake()->image('logo.png'),
            'favicon' => UploadedFile::fake()->image('favicon.png'),
        ])->assertRedirect();

        $theme = Theme::current();
        $this->assertSame('#112233', $theme->primary_color);
        $this->assertSame('Inter', $theme->font_family);
        $this->assertTrue($theme->dark_mode);
        Storage::disk('public')->assertExists($theme->logo);
        Storage::disk('public')->assertExists($theme->favicon);

        $this->actingAs($admin)->post(route('theme.reset'))->assertRedirect();

        $theme->refresh();
        $this->assertSame('#1e40af', $theme->primary_color);
        $this->assertSame('#f97316', $theme->secondary_color);
        $this->assertSame('Segoe UI', $theme->font_family);
        $this->assertFalse($theme->dark_mode);
    }
}
