<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalSignature extends Model
{
    protected $table = 'digital_signatures';
    protected $fillable = ['user_id', 'file_ttd'];

    public function user() { return $this->belongsTo(User::class); }
}
