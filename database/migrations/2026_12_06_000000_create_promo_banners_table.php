<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('promo_banners', function (Blueprint $table) {
            $table->id();
            $table->string('gambar');
            $table->string('alt_text');
            $table->timestamps();
        });

        $now = now();
        DB::table('promo_banners')->insert([
            'gambar' => 'assets/images/ppdb/ppdb_mtsserpong.png',
            'alt_text' => 'Pendaftaran PPDB MTs Serpong',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('promo_banners');
    }
};
