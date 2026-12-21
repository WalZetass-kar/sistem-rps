<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Rps extends Model
{
    use SoftDeletes;

    public const VERSIONABLE_FIELDS = [
        'mata_kuliah_id',
        'kurikulum_id',
        'tahun_akademik',
        'semester',
        'deskripsi',
        'bahan_kajian',
        'metode_pembelajaran',
        'media_pembelajaran',
        'pengalaman_belajar',
        'kriteria_penilaian',
        'bobot_penilaian',
        'referensi_utama',
        'referensi_pendukung',
    ];

    protected $table = 'rps';
    protected $fillable = [
        'kode_rps', 'nomor_dokumen', 'mata_kuliah_id', 'dosen_id', 'prodi_id',
        'kurikulum_id', 'tahun_akademik', 'semester', 'deskripsi',
        'bahan_kajian', 'metode_pembelajaran', 'media_pembelajaran',
        'pengalaman_belajar', 'kriteria_penilaian', 'bobot_penilaian',
        'referensi_utama', 'referensi_pendukung',
        'submitted_at', 'approved_at', 'approved_by',
        'is_archived', 'archived_at', 'archived_by',
    ];
    protected $casts = [
        'submitted_at' => 'datetime',
        'approved_at'  => 'datetime',
        'archived_at'  => 'datetime',
        'is_archived'  => 'boolean',
    ];

    public function mataKuliah() { return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id'); }
    public function dosen() { return $this->belongsTo(Dosen::class, 'dosen_id'); }
    public function prodi() { return $this->belongsTo(ProgramStudi::class, 'prodi_id'); }
    public function kurikulum() { return $this->belongsTo(Kurikulum::class, 'kurikulum_id'); }
    public function approvedBy() { return $this->belongsTo(User::class, 'approved_by'); }
    public function details() { return $this->hasMany(RpsDetail::class, 'rps_id')->orderBy('pertemuan_ke'); }
    public function revisions() { return $this->hasMany(RpsRevision::class, 'rps_id')->latest(); }
    public function cpls() { return $this->belongsToMany(Cpl::class, 'rps_cpl'); }
    public function cpmks() { return $this->belongsToMany(Cpmk::class, 'rps_cpmk'); }
    public function subCpmks() { return $this->belongsToMany(SubCpmk::class, 'rps_sub_cpmk'); }
    public function reviewComments() { return $this->hasMany(ReviewComment::class, 'rps_id')->latest(); }
    public function downloadLogs() { return $this->hasMany(DownloadLog::class, 'rps_id'); }
    public function attachments() { return $this->hasMany(\App\Models\Attachment::class, 'rps_id'); }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'draft'     => '<span class="badge bg-secondary">Draft</span>',
            'diajukan'  => '<span class="badge bg-warning text-dark">Diajukan</span>',
            'revisi'    => '<span class="badge bg-danger">Revisi</span>',
            'disetujui' => '<span class="badge bg-success">Disetujui</span>',
            default     => '<span class="badge bg-secondary">'.e($this->status).'</span>',
        };
    }

    public function makeVersionSnapshot(): array
    {
        $this->loadMissing(['details', 'cpls', 'cpmks', 'subCpmks']);

        return [
            'rps' => $this->only(self::VERSIONABLE_FIELDS),
            'details' => $this->details
                ->map(fn (RpsDetail $detail) => $detail->only([
                    'pertemuan_ke',
                    'kemampuan_akhir',
                    'materi',
                    'metode',
                    'waktu',
                    'pengalaman_belajar',
                    'indikator',
                    'kriteria',
                    'bobot',
                ]))
                ->values()
                ->all(),
            'cpl_ids' => $this->cpls->pluck('id')->all(),
            'cpmk_ids' => $this->cpmks->pluck('id')->all(),
            'sub_cpmk_ids' => $this->subCpmks->pluck('id')->all(),
        ];
    }

    public function restoreFromVersionSnapshot(array $snapshot): void
    {
        $normalized = $this->normalizeVersionSnapshot($snapshot);

        DB::transaction(function () use ($normalized) {
            $this->update($normalized['rps']);

            $this->details()->delete();
            foreach ($normalized['details'] as $detail) {
                $this->details()->create($detail);
            }

            $this->cpls()->sync($normalized['cpl_ids']);
            $this->cpmks()->sync($normalized['cpmk_ids']);
            $this->subCpmks()->sync($normalized['sub_cpmk_ids']);
        });
    }

    private function normalizeVersionSnapshot(array $snapshot): array
    {
        if (isset($snapshot['rps'])) {
            return [
                'rps' => collect($snapshot['rps'])->only(self::VERSIONABLE_FIELDS)->toArray(),
                'details' => collect($snapshot['details'] ?? [])->map(function (array $detail) {
                    return collect($detail)->only([
                        'pertemuan_ke',
                        'kemampuan_akhir',
                        'materi',
                        'metode',
                        'waktu',
                        'pengalaman_belajar',
                        'indikator',
                        'kriteria',
                        'bobot',
                    ])->toArray();
                })->all(),
                'cpl_ids' => array_values($snapshot['cpl_ids'] ?? []),
                'cpmk_ids' => array_values($snapshot['cpmk_ids'] ?? []),
                'sub_cpmk_ids' => array_values($snapshot['sub_cpmk_ids'] ?? []),
            ];
        }

        return [
            'rps' => collect($snapshot)->only(self::VERSIONABLE_FIELDS)->toArray(),
            'details' => [],
            'cpl_ids' => [],
            'cpmk_ids' => [],
            'sub_cpmk_ids' => [],
        ];
    }
}
