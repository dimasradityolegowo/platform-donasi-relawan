<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('nama_donatur');
            $table->string('nama_kampanye');
            $table->decimal('nominal', 15, 2);
            $table->string('metode_pembayaran');
            $table->text('pesan')->nullable();
            $table->string('bukti_transfer');
            $table->enum('status', [
                'menunggu',
                'diverifikasi',
                'ditolak'
            ])->default('menunggu');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasis');
    }
};
