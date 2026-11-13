
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users');

            $table->unsignedTinyInteger('nomor_meja')->nullable();

            $table->enum('metode_bayar', ['Tunai', 'QRIS']);

            $table->enum('status', [
                'Baru',
                'Diproses',
                'Selesai',
                'Dibatalkan'
            ])->default('Baru');

            $table->decimal('subtotal', 15, 2);
            $table->decimal('biaya_service', 15, 2);
            $table->decimal('pajak', 15, 2);
            $table->decimal('total', 15, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
