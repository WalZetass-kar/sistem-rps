<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ApprovalStep extends Model {
    protected $fillable = ['nama_step','role_required','urutan','is_active'];
    protected $casts = ['is_active'=>'boolean'];
    public function histories() { return $this->hasMany(ApprovalHistory::class); }
}
