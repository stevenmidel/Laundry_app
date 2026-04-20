<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('unit_usahas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_laundry');
            $table->string('foto_laundry');
            $table->string('nama_jalan');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->integer('harga');
            $table->enum('jenis_layanan', ['Kiloan', 'Satuan']);
            $table->time('weekday_open');
            $table->time('weekday_close');
            $table->time('weekend_open');
            $table->time('weekend_close');
            $table->text('keterangan')->nullable();
            $table->decimal('rating', 2, 1)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_usahas');
    }
};
