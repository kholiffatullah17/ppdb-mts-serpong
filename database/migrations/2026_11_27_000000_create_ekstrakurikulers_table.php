<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ekstrakurikulers', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi');
            $table->string('ikon');
            $table->timestamps();
        });

        DB::table('ekstrakurikulers')->insert([
            [
                'nama' => 'Seni Tari',
                'deskripsi' => 'Wadah ekspresi dan kreativitas siswa dalam melestarikan seni tari tradisional maupun kreasi, serta melatih keluwesan, rasa percaya diri, dan kecintaan terhadap budaya bangsa.',
                'ikon' => 'lni lni-music',
            ],
            [
                'nama' => 'Futsal',
                'deskripsi' => 'Wadah pembinaan bakat olahraga futsal untuk melatih fisik, stamina, strategi permainan, serta menjunjung tinggi sportivitas dan kerja sama tim.',
                'ikon' => 'lni lni-basketball',
            ],
            [
                'nama' => 'Pencak Silat',
                'deskripsi' => 'Wadah pembinaan seni bela diri tradisional untuk melatih ketangkasan, pembentukan mental yang tangguh, kedisiplinan, serta pertahanan diri yang berlandaskan akhlak mulia.',
                'ikon' => 'lni lni-shield',
            ],
            [
                'nama' => 'Marching Band',
                'deskripsi' => 'Mengasah kemampuan musik, ritme, dan kekompakan baris-berbaris bernada untuk menampilkan pertunjukan yang harmonis dan memukau.',
                'ikon' => 'lni lni-bullhorn',
            ],
            [
                'nama' => 'Pramuka',
                'deskripsi' => 'Membentuk karakter siswa yang mandiri, disiplin, berjiwa kepemimpinan, berakhlak mulia, serta memiliki kepedulian tinggi terhadap sesama.',
                'ikon' => 'lni lni-flag',
            ],
            [
                'nama' => 'Paskibra',
                'deskripsi' => 'Melatih ketahanan fisik, kedisiplinan tinggi, dan tata cara baris-berbaris presisi untuk tugas pengibaran bendera serta pembentukan jiwa nasionalisme.',
                'ikon' => 'lni lni-user',
            ],
            [
                'nama' => 'Marawis & Hadroh',
                'deskripsi' => 'Seni musik tepuk Islami khas yang memadukan ritme perkusi dan lantunan shalawat untuk melestarikan kebudayaan Islam di lingkungan madrasah.',
                'ikon' => 'lni lni-music',
            ],
            [
                'nama' => 'Hadroh',
                'deskripsi' => 'Kegiatan seni rebana Islami untuk meningkatkan kecintaan siswa kepada Nabi Muhammad SAW melalui syiar lantunan shalawat dan seni musik tradisional.',
                'ikon' => 'lni lni-mic',
            ],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('ekstrakurikulers');
    }
};
