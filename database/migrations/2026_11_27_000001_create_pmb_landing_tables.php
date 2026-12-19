<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tb_pmb_landing')) {
            Schema::create('tb_pmb_landing', function (Blueprint $table) {
                $table->increments('id');
                $table->string('tahun_akademik', 30)->default('2026/2027');
                $table->string('brosur_file', 255)->default('pdf/BROSUR_PMB_STAINAA_2026.pdf');
                $table->text('video_url')->nullable();
                $table->string('tentang_judul', 150)->default('Tentang STAINAA');
                $table->text('tentang_deskripsi')->nullable();
                $table->text('visi')->nullable();
                $table->text('misi')->nullable();
                $table->string('email_kontak', 150)->default('stainaa@stainaa.ac.id');
                $table->text('alamat_footer')->nullable();
                $table->text('maps_embed_url')->nullable();
                $table->text('maps_arah_url')->nullable();
                $table->timestamp('updated_at')->nullable();
            });
        }

        if (!Schema::hasTable('tb_pmb_landing_jadwal')) {
            Schema::create('tb_pmb_landing_jadwal', function (Blueprint $table) {
                $table->increments('id');
                $table->string('judul', 100);
                $table->string('subjudul', 150)->default('');
                $table->string('tanggal_teks', 100);
                $table->string('ikon', 60)->default('bi-calendar-event');
                $table->integer('urutan')->default(1);
                $table->enum('status', ['aktif', 'tidak'])->default('aktif');
            });
        }

        if (!Schema::hasTable('tb_pmb_landing_alur')) {
            Schema::create('tb_pmb_landing_alur', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('urutan')->default(1);
                $table->string('judul', 120);
                $table->text('deskripsi');
                $table->string('ikon', 60)->default('bi-check-circle-fill');
                $table->enum('status', ['aktif', 'tidak'])->default('aktif');
            });
        }

        if (!Schema::hasTable('tb_pmb_landing_kontak')) {
            Schema::create('tb_pmb_landing_kontak', function (Blueprint $table) {
                $table->increments('id');
                $table->string('label', 80);
                $table->string('nomor_hp', 40);
                $table->integer('urutan')->default(1);
                $table->enum('status', ['aktif', 'tidak'])->default('aktif');
            });
        }

        if (!Schema::hasTable('tb_pmb_landing_footer_prodi')) {
            Schema::create('tb_pmb_landing_footer_prodi', function (Blueprint $table) {
                $table->increments('id');
                $table->string('nama_fakultas', 100);
                $table->string('nama_prodi', 150);
                $table->text('url_detail')->nullable();
                $table->integer('urutan')->default(1);
                $table->enum('status', ['aktif', 'tidak'])->default('aktif');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pmb_landing_footer_prodi');
        Schema::dropIfExists('tb_pmb_landing_kontak');
        Schema::dropIfExists('tb_pmb_landing_alur');
        Schema::dropIfExists('tb_pmb_landing_jadwal');
        Schema::dropIfExists('tb_pmb_landing');
    }
};
