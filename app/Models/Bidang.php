<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    protected $table = 'bidang';
    protected $guarded = [];
    public $timestamps = false;

    public function proyek() { return $this->hasMany(Proyek::class); }
    public function persen(): int { return $this->pagu > 0 ? (int) round($this->realisasi / $this->pagu * 100) : 0; }
}
