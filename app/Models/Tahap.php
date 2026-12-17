<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tahap extends Model
{
    protected $table = 'tahap';
    protected $guarded = [];
    public $timestamps = false;

    protected $casts = ['mulai' => 'date', 'selesai' => 'date'];
    public function proyek() { return $this->belongsTo(Proyek::class); }
}
