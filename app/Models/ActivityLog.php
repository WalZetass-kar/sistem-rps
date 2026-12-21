<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';
    protected $fillable = ['user_id', 'aktivitas', 'deskripsi', 'ip_address', 'user_agent'];

    public function user() { return $this->belongsTo(User::class); }

    public static function log(string $aktivitas, string $deskripsi = ''): void
    {
        static::create([
            'user_id'    => auth()->id(),
            'aktivitas'  => $aktivitas,
            'deskripsi'  => $deskripsi,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
