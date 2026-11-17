<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_menu', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        Schema::table('bahan', function (Blueprint $table) {
            $table->string('kode')->nullable()->unique();
        });

        Schema::table('menu', function (Blueprint $table) {
            $table->string('kode')->nullable()->unique();

            $table->foreignId('kategori_menu_id')
                ->nullable()
                ->constrained('kategori_menu')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('menu', function (Blueprint $table) {
            $table->dropForeign(['kategori_menu_id']);
            $table->dropUnique(['kode']);
            $table->dropColumn(['kode', 'kategori_menu_id']);
        });

        Schema::table('bahan', function (Blueprint $table) {
            $table->dropUnique(['kode']);
            $table->dropColumn('kode');
        });

        Schema::dropIfExists('kategori_menu');
    }
};
