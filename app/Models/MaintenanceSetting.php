<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MaintenanceSetting extends Model {
    protected $fillable = ['is_active','pesan','jadwal_mulai','jadwal_selesai'];
    protected $casts = ['is_active'=>'boolean','jadwal_mulai'=>'datetime','jadwal_selesai'=>'datetime'];
    public static function current(): self {
        return static::firstOrCreate([], ['is_active'=>false,'pesan'=>'Sistem sedang dalam pemeliharaan. Silakan coba beberapa saat lagi.']);
    }
}
