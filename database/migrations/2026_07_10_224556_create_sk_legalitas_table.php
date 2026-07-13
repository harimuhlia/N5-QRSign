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
        Schema::create('sk_legalitas', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->date('tanggal_sk');
            $table->string('nomor_sk');
            $table->enum('jenis_file',['pdf','gambar']);
            $table->string('file');
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sk_legalitas');
    }
};
