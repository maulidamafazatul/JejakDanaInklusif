<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $guarded = [];
    protected $casts = ['dijawab_at' => 'datetime'];

    public const STATUS = ['menunggu', 'terverifikasi', 'ditindaklanjuti', 'ditolak'];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    /** Terverifikasi atau sudah ditindaklanjuti: boleh dipakai sebagai bukti di halaman proyek. */
    public function scopeTerbukti($q)
    {
        return $q->whereIn('status', ['terverifikasi', 'ditindaklanjuti']);
    }

    /** Nama publik disamarkan: "Agus S., RW 03". Nama lengkap hanya untuk admin. */
    public function pelaporPublik(): string
    {
        $p = preg_split('/\s+/', trim($this->nama_pelapor));
        $n = $p[0] ?? 'Warga';
        if (isset($p[1])) {
            $n .= ' '.mb_substr($p[1], 0, 1).'.';
        }

        return $n.($this->rw ? ', RW '.$this->rw : '');
    }

    public function statusLabel(): string
    {
        return [
            'menunggu' => 'Menunggu verifikasi',
            'terverifikasi' => 'Terverifikasi',
            'ditindaklanjuti' => 'Ditindaklanjuti',
            'ditolak' => 'Ditolak',
        ][$this->status] ?? $this->status;
    }

    public function kesesuaianLabel(): string
    {
        return $this->kesesuaian === 'sesuai' ? 'Sesuai' : 'Tidak Sesuai';
    }
}
