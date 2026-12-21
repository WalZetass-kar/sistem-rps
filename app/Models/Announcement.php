<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Announcement extends Model {
    protected $fillable = ['user_id','judul','isi','kategori','is_pinned','is_active','lampiran','published_at'];
    protected $casts = ['is_pinned'=>'boolean','is_active'=>'boolean','published_at'=>'datetime'];
    public function user() { return $this->belongsTo(User::class); }
}
