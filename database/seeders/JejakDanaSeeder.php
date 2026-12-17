<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\Dokumen;
use App\Models\Laporan;
use App\Models\Pelaksana;
use App\Models\Proyek;
use App\Models\SshReferensi;
use App\Models\Tahap;
use App\Models\Termin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Data PROTOTIPE. Nama wilayah, regulasi dan Dana Kelurahan Rp200 juta mengacu sumber publik;
 * pagu bidang, RAB, harga, pelaksana dan laporan warga adalah SIMULASI (lihat halaman Metodologi).
 */
class JejakDanaSeeder extends Seeder
{
    public function run(): void
    {
        $bidang = [];
        foreach ([
            ['B1', 'Pembangunan Sarana & Prasarana', 'Permendagri 130/2018', 720_000_000, 530_000_000],
            ['B2', 'Pemberdayaan Masyarakat & UMKM', 'Permendagri 130/2018', 310_000_000, 195_000_000],
            ['B3', 'Operasional Pemerintahan', 'Simulasi', 220_000_000, 175_000_000],
            ['B4', 'Pembinaan Kemasyarakatan', 'Simulasi', 120_000_000, 75_000_000],
            ['B5', 'Penanggulangan Bencana & Kesehatan Lingkungan', 'Simulasi', 80_000_000, 40_000_000],
        ] as [$kode, $nama, $dasar, $pagu, $real]) {
            $bidang[$kode] = Bidang::create(compact('kode', 'nama', 'dasar', 'pagu') + ['realisasi' => $real]);
        }

        $pel = [];
        foreach ([
            'jkm' => ['CV. Jember Karya Mandiri', 'CV'],
            'tirta' => ['CV. Tirta Argopuro', 'CV'],
            'cahaya' => ['CV. Cahaya Timur Teknik', 'CV'],
            'sejahtera' => ['Pokmas Sejahtera Karangrejo', 'Pokmas'],
            'sehat' => ['Pokmas Sehat Bersama', 'Pokmas'],
            'swakelola' => ['Tim Swakelola Kelurahan', 'Swakelola'],
        ] as $k => [$nama, $jenis]) {
            $pel[$k] = Pelaksana::create(compact('nama', 'jenis'));
        }

        $sumber = 'Simulasi (acuan SSH/HSPK Kab. Jember perlu diverifikasi)';
        $ssh = [];
        foreach ([
            'paving' => ['Pemasangan paving block', 'm²', 185_000],
            'drainase' => ['Saluran drainase pasangan batu dengan penutup beton', 'm', 1_380_000],
            'pju' => ['Lampu PJU tenaga surya terpasang', 'titik', 7_900_000],
            'gerobak' => ['Gerobak dan perlengkapan UMKM', 'paket', 3_650_000],
            'selokan' => ['Normalisasi dan pasangan selokan', 'm', 155_000],
        ] as $k => [$uraian, $satuan, $harga]) {
            $ssh[$k] = SshReferensi::create(compact('uraian', 'satuan', 'harga', 'sumber') + ['tahun' => 2026]);
        }

        $data = [
            ['paving-sumberdandang-rw05', 'B1', 'jkm', 'paving', 'Pavingisasi Gang Sumberdandang RW 05', 'Lingkungan Sumberdandang, RW 05', -8.174200, 113.719500, 165_000_000, 900, 'm²', 183_333, 3,
                'Pemasangan paving block pada gang permukiman agar tidak becek saat hujan.',
                'Pemasangan paving 900 m² dinyatakan berjalan 75%.',
                [[49_500_000, 'dibayar', 'Uang muka 30%'], [74_250_000, 'dibayar', 'Progres 50%'], [41_250_000, 'belum', 'Pelunasan']]],
            ['drainase-brantas-gang-iv', 'B1', 'tirta', 'drainase', 'Rehabilitasi Saluran Drainase Jl. Brantas Gang IV', 'Jl. Brantas Gang IV', -8.171800, 113.715200, 210_000_000, 115, 'm', 1_826_087, 4,
                'Perbaikan saluran air agar tidak meluap ke jalan saat hujan deras.',
                'Pasangan batu kali dan penutup beton bertulang sepanjang 115 m dinyatakan selesai 100%.',
                [[63_000_000, 'dibayar', 'Uang muka 30%'], [84_000_000, 'dibayar', 'Progres 70%'], [42_000_000, 'dibayar', 'Selesai fisik'], [21_000_000, 'ditahan', 'Retensi 10% sampai uji publik selesai']]],
            ['pju-tenaga-surya-jl-tidar', 'B1', 'cahaya', 'pju', '18 Lampu PJU Tenaga Surya Jl. Tidar', 'Jl. Tidar', -8.176500, 113.722100, 145_000_000, 18, 'titik', 8_055_556, 4,
                'Penerangan jalan tenaga surya di ruas rawan gelap.',
                '18 titik lampu terpasang dan menyala 100%.',
                [[58_000_000, 'dibayar', 'Uang muka 40%'], [87_000_000, 'dibayar', 'Pelunasan']]],
            ['gerobak-umkm-krajan', 'B2', 'sejahtera', 'gerobak', 'Gerobak & Alat Kemasan UMKM', 'Lingkungan Krajan', -8.173100, 113.717800, 95_000_000, 25, 'paket', 3_800_000, 3,
                'Bantuan gerobak dan alat kemasan untuk pelaku usaha mikro.',
                '25 paket dipesan; 50% sudah diserahkan ke penerima.',
                [[47_500_000, 'dibayar', 'Termin 1 (50%)'], [47_500_000, 'belum', 'Termin 2 (50%)']]],
            ['posyandu-melati-ix', 'B5', 'sehat', null, 'Posyandu Melati IX & Alat Ukur Stunting', 'Posyandu Melati IX', -8.178000, 113.716000, 75_000_000, null, null, null, 3,
                'Perbaikan ruang posyandu dan pengadaan alat ukur tinggi serta berat badan balita.',
                'Pembangunan ruang 60% dan pengadaan alat ukur 40%.',
                [[30_000_000, 'dibayar', 'Termin 1 (40%)'], [45_000_000, 'belum', 'Termin 2 (60%)']]],
            ['selokan-mastrip-timur', 'B1', 'swakelola', 'selokan', 'Normalisasi Selokan Jl. Mastrip Timur', 'Jl. Mastrip Timur', -8.169500, 113.720400, 80_000_000, 500, 'm', 160_000, 1,
                'Pengerukan dan perbaikan selokan swakelola oleh warga setempat.',
                'Belum dimulai; menunggu RAB dan penetapan pelaksana swakelola.',
                [[80_000_000, 'belum', 'Dibayar bertahap sesuai progres']]],
        ];

        $skip = ['posyandu-melati-ix' => ['Nilai Kontrak']];

        foreach ($data as $i => [$slug, $b, $p, $s, $nama, $lokasi, $lat, $lng, $pagu, $vol, $sat, $hs, $aktif, $desk, $klaim, $termin]) {
            $pr = Proyek::create([
                'slug' => $slug, 'bidang_id' => $bidang[$b]->id, 'pelaksana_id' => $pel[$p]->id,
                'ssh_id' => $s ? $ssh[$s]->id : null, 'nama' => $nama, 'lokasi' => $lokasi,
                'lat' => $lat, 'lng' => $lng, 'pagu' => $pagu, 'volume' => $vol, 'satuan' => $sat,
                'harga_satuan' => $hs, 'tahap_aktif' => $aktif, 'deskripsi' => $desk, 'klaim' => $klaim,
            ]);

            $mulai = Carbon::create(2026, 4, 6)->addDays($i * 9);
            foreach (range(1, 4) as $t) {
                $status = $t < $aktif ? 'selesai' : ($t === $aktif ? 'berjalan' : 'belum');
                $m = $t <= $aktif ? $mulai->copy()->addDays(21 * ($t - 1)) : null;
                Tahap::create([
                    'proyek_id' => $pr->id, 'tahap' => $t, 'status' => $status,
                    'mulai' => $m, 'selesai' => $status === 'selesai' ? $m->copy()->addDays(20) : null,
                ]);

                $wajib = config("jejakdana.dokumen_wajib.$t");
                if ($t > $aktif) {
                    continue;
                }
                if ($t === $aktif) {
                    array_pop($wajib); // dokumen penutup tahap berjalan belum terbit
                }
                foreach ($wajib as $jenis) {
                    if (in_array($jenis, $skip[$slug] ?? [], true)) {
                        continue;
                    }
                    Dokumen::create(['proyek_id' => $pr->id, 'tahap' => $t, 'jenis' => $jenis]);
                }
            }

            foreach ($termin as $n => [$nilai, $st, $ket]) {
                Termin::create([
                    'proyek_id' => $pr->id, 'urutan' => $n + 1, 'nilai' => $nilai, 'status' => $st, 'keterangan' => $ket,
                    'tanggal' => $st === 'dibayar' ? $mulai->copy()->addDays(45 + $n * 20) : null,
                ]);
            }
        }

        $id = fn (string $slug) => Proyek::where('slug', $slug)->value('id');
        foreach ([
            ['paving-sumberdandang-rw05', 'Hendra Pratama', '05', 'sesuai', 'Paving sudah rata dan air tidak menggenang di depan rumah saya.', 'terverifikasi', null],
            ['paving-sumberdandang-rw05', 'Rina Wulandari', '05', 'sesuai', 'Pengerjaan rapi, pekerja datang tiap hari.', 'terverifikasi', null],
            ['drainase-brantas-gang-iv', 'Agus Santoso', '03', 'tidak_sesuai', 'Ada 3 titik penutup beton yang retak rambut dan aliran air masih tersendat saat hujan deras.', 'ditindaklanjuti', 'Terima kasih. Tim kelurahan akan memeriksa ulang bersama pelaksana pada 12 Desember 2026; retensi 10% belum dibayar.'],
            ['drainase-brantas-gang-iv', 'Dewi Kartika', '03', 'tidak_sesuai', 'Sambungan saluran di ujung gang belum tersambung ke saluran utama.', 'menunggu', null],
            ['pju-tenaga-surya-jl-tidar', 'Ahmad Fauzi', '08', 'sesuai', 'Semua lampu menyala saat malam. Ruas Jl. Tidar kini lebih terang.', 'terverifikasi', null],
            ['posyandu-melati-ix', 'Nurul Hidayah', '09', 'sesuai', 'Ruang posyandu sudah dipakai untuk penimbangan bulan ini.', 'terverifikasi', null],
        ] as $n => [$slug, $nama, $rw, $kes, $cat, $st, $jawab]) {
            Laporan::create([
                'proyek_id' => $id($slug), 'kode' => sprintf('JD-2026-%04d', $n + 1), 'nama_pelapor' => $nama, 'rw' => $rw,
                'kesesuaian' => $kes, 'catatan' => $cat, 'status' => $st, 'jawaban' => $jawab,
                'dijawab_at' => $jawab ? now()->subDays(2) : null,
                'created_at' => now()->subDays(10 - $n), 'updated_at' => now()->subDays(10 - $n),
            ]);
        }
    }
}
