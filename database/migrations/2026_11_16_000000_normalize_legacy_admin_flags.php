<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::table('users')->update(['is_admin' => false]);
        DB::table('users')
            ->where('nisn', '241011402461')
            ->update(['is_admin' => true]);
    }

    public function down()
    {
        // Keep the corrected, user-managed admin flags when rolling back.
    }
};
