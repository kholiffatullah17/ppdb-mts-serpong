<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('beritas', function (Blueprint $table) {
            $table->string('judul')->nullable();
            $table->string('kategori')->nullable();
            $table->text('konten')->nullable();
            $table->string('gambar')->nullable();
        });
    }

    public function down()
    {
        Schema::table('beritas', function (Blueprint $table) {
            $table->dropColumn(['judul', 'kategori', 'konten', 'gambar']);
        });
    }
};
