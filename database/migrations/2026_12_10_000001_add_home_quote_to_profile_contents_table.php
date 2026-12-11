<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Kutipan singkat Direktur Utama yang tampil di Beranda (diisi dari Admin > Profil > Sambutan)
    public function up(): void
    {
        if (! Schema::hasColumn('profile_contents', 'home_quote')) {
            Schema::table('profile_contents', function (Blueprint $table) {
                $table->text('home_quote')->nullable()->after('additional_info');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('profile_contents', 'home_quote')) {
            Schema::table('profile_contents', function (Blueprint $table) {
                $table->dropColumn('home_quote');
            });
        }
    }
};
