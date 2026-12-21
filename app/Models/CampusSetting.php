<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampusSetting extends Model
{
    protected $table = 'campus_settings';
    protected $fillable = [
        'nama_kampus', 'logo', 'hero_image', 'alamat', 'telepon', 'email', 'website',
        'nama_direktur', 'nama_kaprodi', 'footer_pdf', 'header_pdf', 'tahun_aktif',
    ];

    public static function get(): self
    {
        return static::firstOrCreate([], ['nama_kampus' => 'Sistem RPS']);
    }
}
