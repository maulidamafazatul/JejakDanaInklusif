<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Termin extends Model
{
    protected $table = 'termin';
    protected $guarded = [];
    public $timestamps = false;

    protected $casts = ['tanggal' => 'date'];
    public function proyek() { return $this->belongsTo(Proyek::class); }
}
