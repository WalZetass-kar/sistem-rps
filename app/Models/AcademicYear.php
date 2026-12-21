<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AcademicYear extends Model {
    protected $fillable = ['nama_tahun','semester','status_aktif','tanggal_mulai','tanggal_selesai'];
    protected $casts = ['status_aktif'=>'boolean','tanggal_mulai'=>'date','tanggal_selesai'=>'date'];
    public function rps() { return $this->hasMany(Rps::class); }
    public static function aktif() { return static::where('status_aktif', true)->first(); }
    public function getLabelAttribute(): string { return $this->nama_tahun.' '.ucfirst($this->semester); }
}
