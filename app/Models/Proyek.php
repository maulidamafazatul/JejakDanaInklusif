<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyek extends Model
{
    protected $table = 'proyek';
    protected $guarded = [];
    protected $casts = ['lat' => 'float', 'lng' => 'float'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function bidang() { return $this->belongsTo(Bidang::class); }
    public function pelaksana() { return $this->belongsTo(Pelaksana::class); }
    public function ssh() { return $this->belongsTo(SshReferensi::class, 'ssh_id'); }
    public function tahap() { return $this->hasMany(Tahap::class)->orderBy('tahap'); }
    public function dokumen() { return $this->hasMany(Dokumen::class); }
    public function termin() { return $this->hasMany(Termin::class)->orderBy('urutan'); }
    public function laporan() { return $this->hasMany(Laporan::class)->latest(); }

    /** Dana terserap = jumlah termin berstatus "dibayar". Pakai withSum('termin as terserap') agar hemat query. */
    public function terserap(): int
    {
        if (array_key_exists('terserap', $this->attributes)) {
            return (int) $this->attributes['terserap'];
        }

        return (int) $this->termin->where('status', 'dibayar')->sum('nilai');
    }

    public function persen(): int
    {
        return $this->pagu > 0 ? (int) round($this->terserap() / $this->pagu * 100) : 0;
    }

    public function retensi(): int
    {
        return (int) $this->termin->where('status', 'ditahan')->sum('nilai');
    }

    /** Selisih harga satuan terhadap standar, dalam persen. Null jika proyek berupa paket. */
    public function selisihHarga(): ?float
    {
        if (! $this->ssh || ! $this->harga_satuan) {
            return null;
        }

        return round(($this->harga_satuan - $this->ssh->harga) / $this->ssh->harga * 100, 1);
    }

    public function labelHarga(): string
    {
        $s = $this->selisihHarga();
        if ($s === null) {
            return 'Paket non-satuan';
        }
        if ($s <= config('jejakdana.ambang_wajar')) {
            return 'Wajar';
        }

        return $s <= config('jejakdana.ambang_perhatian') ? 'Perhatian' : 'Perlu Tinjauan';
    }

    public function labelClass(): string
    {
        return in_array($this->labelHarga(), ['Perhatian', 'Perlu Tinjauan']) ? 'warn' : 'ok';
    }

    public function dokumenLengkap(int $tahap): bool
    {
        $wajib = config("jejakdana.dokumen_wajib.$tahap", []);

        return collect($wajib)->diff($this->dokumen->where('tahap', $tahap)->pluck('jenis'))->isEmpty();
    }
}
