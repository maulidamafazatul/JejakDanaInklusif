<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bidang', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 8);
            $t->string('nama');
            $t->string('dasar')->nullable();
            $t->unsignedBigInteger('pagu');
            $t->unsignedBigInteger('realisasi');
        });

        Schema::create('pelaksana', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('jenis', 20);
        });

        Schema::create('ssh_referensi', function (Blueprint $t) {
            $t->id();
            $t->string('uraian');
            $t->string('satuan', 20);
            $t->unsignedBigInteger('harga');
            $t->string('sumber');
            $t->unsignedSmallInteger('tahun');
        });

        Schema::create('proyek', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->foreignId('bidang_id')->constrained('bidang');
            $t->foreignId('pelaksana_id')->constrained('pelaksana');
            $t->foreignId('ssh_id')->nullable()->constrained('ssh_referensi');
            $t->string('nama');
            $t->string('lokasi');
            $t->decimal('lat', 9, 6)->nullable();
            $t->decimal('lng', 9, 6)->nullable();
            $t->unsignedBigInteger('pagu');
            $t->decimal('volume', 12, 2)->nullable();
            $t->string('satuan', 20)->nullable();
            $t->unsignedBigInteger('harga_satuan')->nullable();
            $t->unsignedTinyInteger('tahap_aktif')->default(1);
            $t->text('deskripsi');
            $t->text('klaim')->nullable();
            $t->timestamps();
        });

        Schema::create('tahap', function (Blueprint $t) {
            $t->id();
            $t->foreignId('proyek_id')->constrained('proyek')->cascadeOnDelete();
            $t->unsignedTinyInteger('tahap');
            $t->date('mulai')->nullable();
            $t->date('selesai')->nullable();
            $t->string('status', 20)->default('belum');
            $t->unique(['proyek_id', 'tahap']);
        });

        Schema::create('dokumen', function (Blueprint $t) {
            $t->id();
            $t->foreignId('proyek_id')->constrained('proyek')->cascadeOnDelete();
            $t->unsignedTinyInteger('tahap');
            $t->string('jenis');
            $t->string('url')->nullable();
            $t->timestamps();
        });

        Schema::create('termin', function (Blueprint $t) {
            $t->id();
            $t->foreignId('proyek_id')->constrained('proyek')->cascadeOnDelete();
            $t->unsignedTinyInteger('urutan');
            $t->date('tanggal')->nullable();
            $t->unsignedBigInteger('nilai');
            $t->string('status', 20)->default('belum'); // dibayar | ditahan | belum
            $t->string('keterangan')->nullable();
        });

        Schema::create('laporan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('proyek_id')->constrained('proyek')->cascadeOnDelete();
            $t->string('kode')->unique();
            $t->string('nama_pelapor', 60);
            $t->string('rw', 5)->nullable();
            $t->string('kesesuaian', 20); // sesuai | tidak_sesuai
            $t->text('catatan');
            $t->string('foto')->nullable();
            $t->string('status', 20)->default('menunggu'); // menunggu | terverifikasi | ditindaklanjuti | ditolak
            $t->text('jawaban')->nullable();
            $t->timestamp('dijawab_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['laporan', 'termin', 'dokumen', 'tahap', 'proyek', 'ssh_referensi', 'pelaksana', 'bidang'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
    }
};
