<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Dosen extends Model
{
    use SoftDeletes;

    protected $table = 'dosen';
    protected $fillable = ['user_id', 'nidn', 'nama_dosen', 'gelar', 'prodi_id'];

    public function user() { return $this->belongsTo(User::class); }
    public function prodi() { return $this->belongsTo(ProgramStudi::class, 'prodi_id'); }
    public function rps() { return $this->hasMany(Rps::class, 'dosen_id'); }

    public function getNamaLengkapAttribute(): string
    {
        return trim($this->gelar . ' ' . $this->nama_dosen);
    }
}
