<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\CampusSetting;
use App\Models\NotificationRps;
use App\Models\Reminder;
use App\Models\ReviewComment;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EnterpriseFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_and_pin_announcement(): void
    {
        $admin = $this->createUser('super_admin');

        $response = $this->actingAs($admin)->post(route('announcements.store'), [
            'judul' => 'Ujian Tengah Semester',
            'isi' => 'Jadwal UTS telah dipublikasikan.',
            'kategori' => 'akademik',
            'is_pinned' => '1',
        ]);

        $response->assertRedirect(route('announcements.index'));
        $announcement = Announcement::firstOrFail();

        $this->assertTrue($announcement->is_pinned);
        $this->actingAs($admin)->patch(route('announcements.pin', $announcement))->assertRedirect();

        $announcement->refresh();
        $this->assertFalse($announcement->is_pinned);
    }

    public function test_super_admin_can_update_campus_settings_with_hero_image(): void
    {
        Storage::fake('public');

        $admin = $this->createUser('super_admin');
        CampusSetting::get();

        $response = $this->actingAs($admin)->put(route('settings.campus.update'), [
            'nama_kampus' => 'Politeknik LP3I Pekanbaru',
            'alamat' => 'Jl. Riau No. 1',
            'website' => 'https://lp3i.example.test',
            'hero_image' => UploadedFile::fake()->image('hero.jpg', 1200, 600),
        ]);

        $response->assertRedirect();

        $setting = CampusSetting::get()->fresh();
        $this->assertNotNull($setting->hero_image);
        Storage::disk('public')->assertExists($setting->hero_image);
    }

    public function test_reviewer_can_add_comment_to_rps(): void
    {
        $prodi = $this->createProdi('TI', 'Teknik Informatika');
        $reviewer = $this->createUser('admin_prodi', $prodi);
        $dosen = $this->createUser('dosen', $prodi);
        $mataKuliah = $this->createMataKuliah($prodi);
        $rps = $this->createRps($dosen, $mataKuliah, ['status' => 'diajukan']);

        $response = $this->actingAs($reviewer)->post(route('rps.comments.store', $rps), [
            'section' => 'deskripsi',
            'komentar' => 'Lengkapi deskripsi mata kuliah.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('review_comments', [
            'rps_id' => $rps->id,
            'user_id' => $reviewer->id,
            'section' => 'deskripsi',
            'status' => 'open',
        ]);

        $comment = ReviewComment::firstOrFail();
        $this->actingAs($reviewer)->patch(route('rps.comments.resolve', $comment))->assertRedirect();
        $this->assertDatabaseHas('review_comments', ['id' => $comment->id, 'status' => 'resolved']);
    }

    public function test_notification_can_be_marked_read(): void
    {
        $user = $this->createUser('super_admin');
        $notification = NotificationRps::create([
            'user_id' => $user->id,
            'judul' => 'RPS direvisi',
            'pesan' => 'Silakan perbarui RPS.',
            'tipe' => 'warning',
        ]);

        $this->actingAs($user)->patch(route('notifications.read', $notification))->assertRedirect();

        $this->assertDatabaseHas('notifications_rps', ['id' => $notification->id, 'is_read' => true]);
    }

    public function test_permissions_page_loads_with_seeded_defaults(): void
    {
        $this->seed(PermissionSeeder::class);

        $admin = $this->createUser('super_admin');

        $this->actingAs($admin)
            ->get(route('permissions.index'))
            ->assertOk()
            ->assertSee('create_rps')
            ->assertSee('manage_users');
    }

    public function test_super_admin_can_create_reminder_with_valid_type(): void
    {
        $admin = $this->createUser('super_admin');

        $response = $this->actingAs($admin)->post(route('reminders.store'), [
            'judul' => 'Reminder Review RPS',
            'pesan' => 'Periksa dokumen yang diajukan sebelum tenggat.',
            'tipe' => 'approval',
            'channel' => 'dashboard',
            'jadwal_kirim' => '2026-06-01 08:00:00',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reminders', [
            'judul' => 'Reminder Review RPS',
            'tipe' => 'approval',
            'channel' => 'dashboard',
        ]);

        $reminder = Reminder::firstOrFail();
        $this->assertSame('approval', $reminder->tipe);
    }
}
