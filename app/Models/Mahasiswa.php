<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mahasiswa extends Model
{
    use SoftDeletes;

    protected $table = 'mahasiswa';
    protected $fillable = ['user_id', 'nim', 'nama_mahasiswa', 'prodi_id', 'angkatan'];

    public function user() { return $this->belongsTo(User::class); }
    public function prodi() { return $this->belongsTo(ProgramStudi::class, 'prodi_id'); }
}
