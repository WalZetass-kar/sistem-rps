<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DownloadLog extends Model
{
    protected $table = 'download_logs';
    public $timestamps = false;
    protected $fillable = ['user_id', 'rps_id', 'ip_address', 'user_agent', 'downloaded_at'];
    protected $casts = ['downloaded_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function rps() { return $this->belongsTo(Rps::class); }

    public static function record(int $rpsId): void
    {
        static::create([
            'user_id'       => auth()->id(),
            'rps_id'        => $rpsId,
            'ip_address'    => request()->ip(),
            'user_agent'    => request()->userAgent(),
            'downloaded_at' => now(),
        ]);
    }
}
