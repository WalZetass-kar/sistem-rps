<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DocumentNumber extends Model
{
    protected $table = 'document_numbers';
    protected $fillable = ['format_nomor', 'nomor_terakhir', 'tahun', 'prodi_id'];

    public function prodi() { return $this->belongsTo(ProgramStudi::class, 'prodi_id'); }

    public static function generate(int $prodiId): string
    {
        return DB::transaction(function () use ($prodiId) {
            $tahun = date('Y');
            $record = static::lockForUpdate()->firstOrCreate(
                ['tahun' => $tahun, 'prodi_id' => $prodiId],
                ['format_nomor' => 'RPS/{PRODI}/{TAHUN}/{NO}', 'nomor_terakhir' => 0]
            );
            $record->increment('nomor_terakhir');
            $record->refresh();
            $prodi = ProgramStudi::find($prodiId);
            return str_replace(
                ['{PRODI}', '{TAHUN}', '{NO}'],
                [$prodi?->kode_prodi ?? 'XX', $tahun, str_pad($record->nomor_terakhir, 3, '0', STR_PAD_LEFT)],
                $record->format_nomor
            );
        });
    }
}
