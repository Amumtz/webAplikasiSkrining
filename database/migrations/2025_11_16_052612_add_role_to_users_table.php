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
    Schema::table('users', function (Blueprint $table) {
        // Tambahkan kolom 'role' setelah kolom 'email'
        // Diberi default 'dosen_wali' (misalnya)
        $table->string('role')->after('email')->default('dosen_wali');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        // Ini untuk membatalkan (jika kita rollback)
        $table->dropColumn('role');
    });
}
};
