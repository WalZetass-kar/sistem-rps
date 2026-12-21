<?php

namespace Database\Seeders;

use App\Models\ApprovalStep;
use Illuminate\Database\Seeder;

class ApprovalStepSeeder extends Seeder
{
    public function run(): void
    {
        $steps = [
            ['nama_step' => 'Review Admin Prodi',       'role_required' => 'admin_prodi',      'urutan' => 1],
            ['nama_step' => 'Review Kaprodi',           'role_required' => 'kaprodi',          'urutan' => 2],
            ['nama_step' => 'Review Wakil Direktur',    'role_required' => 'wakil_direktur',   'urutan' => 3],
            ['nama_step' => 'Final Approve Super Admin','role_required' => 'super_admin',      'urutan' => 4],
        ];

        foreach ($steps as $step) {
            ApprovalStep::firstOrCreate(['urutan' => $step['urutan']], $step);
        }
    }
}
