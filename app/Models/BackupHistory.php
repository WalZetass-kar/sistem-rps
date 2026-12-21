<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupHistory extends Model
{
    protected $table = 'backup_histories';
    protected $fillable = ['nama_file', 'ukuran_file', 'tipe_backup', 'created_by'];

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    public function getUkuranFormatAttribute(): string
    {
        $bytes = $this->ukuran_file ?? 0;
        if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024) return round($bytes / 1024, 2) . ' KB';
        return $bytes . ' B';
    }
}
