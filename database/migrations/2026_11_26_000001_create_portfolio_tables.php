<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profil', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email');
            $table->string('telepon');
            $table->string('alamat');
        });

        Schema::create('tbl_portofolio', function (Blueprint $table) {
            $table->id();
            $table->string('kategori');
            $table->string('judul_projek');
            $table->text('deskripsi');
            $table->string('link_projek')->nullable();
        });

        Schema::create('tbl_skill', function (Blueprint $table) {
            $table->id();
            $table->string('nama_skill');
            $table->string('tingkat');
        });

        Schema::create('tbl_pendidikan', function (Blueprint $table) {
            $table->id();
            $table->string('jenjang');
            $table->string('institusi');
            $table->string('tahun_mulai');
            $table->string('tahun_selesai');
            $table->string('keterangan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_pendidikan');
        Schema::dropIfExists('tbl_skill');
        Schema::dropIfExists('tbl_portofolio');
        Schema::dropIfExists('profil');
    }
};
