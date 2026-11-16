<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('registrasis', function (Blueprint $table) {
            if (!Schema::hasColumn('registrasis', 'nama_lengkap')) {
                $table->string('nama_lengkap');
            }
            if (!Schema::hasColumn('registrasis', 'nisn')) {
                $table->string('nisn')->unique();
            }
            if (!Schema::hasColumn('registrasis', 'tempat_lahir')) {
                $table->string('tempat_lahir');
            }
            if (!Schema::hasColumn('registrasis', 'tanggal_lahir')) {
                $table->date('tanggal_lahir');
            }
            if (!Schema::hasColumn('registrasis', 'jenis_kelamin')) {
                $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            }
            if (!Schema::hasColumn('registrasis', 'sekolah_asal')) {
                $table->string('sekolah_asal');
            }
            if (!Schema::hasColumn('registrasis', 'nama_ortu')) {
                $table->string('nama_ortu');
            }
            if (!Schema::hasColumn('registrasis', 'whatsapp')) {
                $table->string('whatsapp');
            }
            if (!Schema::hasColumn('registrasis', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('registrasis', 'pekerjaan_ortu')) {
                $table->string('pekerjaan_ortu')->nullable();
            }
            if (!Schema::hasColumn('registrasis', 'alamat')) {
                $table->text('alamat');
            }
            if (!Schema::hasColumn('registrasis', 'status')) {
                $table->enum('status', ['Pending', 'Diterima', 'Ditolak'])->default('Pending');
            }
        });
    }

    public function down()
    {
        Schema::table('registrasis', function (Blueprint $table) {
            if (Schema::hasColumn('registrasis', 'nisn')) {
                $table->dropUnique('registrasis_nisn_unique');
            }

            $columns = [
                'nama_lengkap',
                'nisn',
                'tempat_lahir',
                'tanggal_lahir',
                'jenis_kelamin',
                'sekolah_asal',
                'nama_ortu',
                'whatsapp',
                'email',
                'pekerjaan_ortu',
                'alamat',
                'status',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('registrasis', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
