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
    Schema::table('borrowings', function (Blueprint $table) {
        // Jika menggunakan VARCHAR, buat panjangnya cukup (misal 20)
        // Jika menggunakan ENUM, pastikan 'pending' ada di daftar
        $table->string('status', 20)->default('pending')->change();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            //
        });
    }
};
