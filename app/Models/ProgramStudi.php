<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
    protected $table = 'program_studi';
    protected $fillable = ['kode_prodi', 'nama_prodi', 'jenjang'];

    public function dosen() { return $this->hasMany(Dosen::class, 'prodi_id'); }
    public function mahasiswa() { return $this->hasMany(Mahasiswa::class, 'prodi_id'); }
    public function mataKuliah() { return $this->hasMany(MataKuliah::class, 'prodi_id'); }
    public function rps() { return $this->hasMany(Rps::class, 'prodi_id'); }
    public function users() { return $this->hasMany(User::class, 'prodi_id'); }
}
