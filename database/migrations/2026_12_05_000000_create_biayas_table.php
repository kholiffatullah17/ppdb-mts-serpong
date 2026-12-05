<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('biayas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kategori');
            $table->unsignedBigInteger('nominal');
            $table->timestamps();
        });

        $now = now();
        DB::table('biayas')->insert([
            ['nama' => 'Formulir Pendaftaran', 'kategori' => 'formulir', 'nominal' => 100000, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'IPP Juli 2027', 'kategori' => 'administrasi', 'nominal' => 250000, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Ulangan Semester 1', 'kategori' => 'administrasi', 'nominal' => 500000, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Iuran OSIS & Kegiatan Murid 1 Tahun', 'kategori' => 'administrasi', 'nominal' => 250000, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Pengelolaan Sarana Madrasah', 'kategori' => 'administrasi', 'nominal' => 1000000, 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Biaya Seragam Untuk Putra & Putri', 'kategori' => 'seragam', 'nominal' => 1110000, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('biayas');
    }
};
