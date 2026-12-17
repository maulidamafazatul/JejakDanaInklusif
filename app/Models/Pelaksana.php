<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelaksana extends Model
{
    protected $table = 'pelaksana';
    protected $guarded = [];
    public $timestamps = false;

    public function proyek() { return $this->hasMany(Proyek::class); }
}
