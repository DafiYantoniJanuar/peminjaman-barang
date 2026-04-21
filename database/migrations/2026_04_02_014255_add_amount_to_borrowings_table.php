<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            // Kita cek dulu, jika kolom belum ada, baru buat.
            if (!Schema::hasColumn('borrowings', 'amount')) {
                $table->integer('amount')->default(1)->after('item_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropColumn('amount');
        });
    }
};