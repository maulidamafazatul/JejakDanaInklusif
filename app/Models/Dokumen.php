<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $table = 'dokumen';
    protected $guarded = [];
    public $timestamps = true;

    public function proyek() { return $this->belongsTo(Proyek::class); }
}
