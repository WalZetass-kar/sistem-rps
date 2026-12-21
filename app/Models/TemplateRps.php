<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplateRps extends Model
{
    protected $table = 'templates_rps';
    protected $fillable = ['nama_template', 'header_template', 'footer_template', 'logo', 'ukuran_font', 'status'];
}
