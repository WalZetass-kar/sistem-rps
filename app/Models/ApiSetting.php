<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ApiSetting extends Model {
    protected $fillable = ['nama','base_url','api_key','api_secret','headers','is_active','last_sync_at'];
    protected $casts = ['headers'=>'array','is_active'=>'boolean','last_sync_at'=>'datetime'];
    protected $hidden = ['api_key','api_secret'];
}
