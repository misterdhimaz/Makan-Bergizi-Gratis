<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE ingredients DROP CONSTRAINT IF EXISTS ingredients_category_check');
        }

        Schema::table('ingredients', function (Blueprint $table) {
            $table->string('category', 50)->change();
        });
    }

    public function down(): void
    {
        // Tidak mengembalikan ke enum sempit agar data kategori yang sudah ada tidak terpotong.
    }
};
