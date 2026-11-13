
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahan', function (Blueprint $table) {
            $table->id();

            $table->string('nama')->unique();
            $table->string('satuan_dasar', 3);

            $table->decimal('stok', 15, 3)->default(0);
            $table->decimal('batas_minimum', 15, 3)->default(0);

            $table->decimal('harga_per_satuan_dasar', 15, 4)->nullable();
            $table->dateTime('harga_diperbarui_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bahan');
    }
};
