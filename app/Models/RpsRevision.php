<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RpsRevision extends Model
{
    protected $table = 'rps_revisions';
    protected $fillable = ['rps_id', 'user_id', 'catatan', 'status_sebelumnya', 'status_baru'];

    public function rps() { return $this->belongsTo(Rps::class); }
    public function user() { return $this->belongsTo(User::class); }
}
