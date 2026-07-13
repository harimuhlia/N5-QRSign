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
        Schema::create('settings', function (Blueprint $table) {

        $table->id();
        $table->string('nama_aplikasi');
        $table->string('nama_instansi');
        $table->text('alamat_instansi')->nullable();
        $table->string('email')->nullable();
        $table->string('telepon')->nullable();
        $table->string('website')->nullable();
        $table->string('logo_aplikasi')->nullable();
        $table->string('favicon')->nullable();
        $table->string('logo_barcode')->nullable();
        $table->text('footer')->nullable();
        $table->timestamps();
        $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
