<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ulasans', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();

            // Relasi ke unit_usahas
            $table->foreignId('unit_usaha_id')
                ->constrained('unit_usahas')
                ->cascadeOnDelete();

            // Relasi ke users (admin yang input)
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Data ulasan
            $table->string('nama_pemberi');
            $table->date('tanggal_ulasan');
            $table->text('ulasan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasans');
    }
};
