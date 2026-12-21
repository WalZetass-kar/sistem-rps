<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Reminder extends Model {
    protected $fillable = ['user_id','judul','pesan','tipe','channel','jadwal_kirim','is_sent','sent_at'];
    protected $casts = ['is_sent'=>'boolean','jadwal_kirim'=>'datetime','sent_at'=>'datetime'];
    public function user() { return $this->belongsTo(User::class); }
}
