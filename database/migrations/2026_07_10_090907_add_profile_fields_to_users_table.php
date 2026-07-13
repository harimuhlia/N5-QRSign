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
        Schema::table('users', function (Blueprint $table) {
            // Biodata
            $table->string('nip')->nullable()->unique()->after('name');
            $table->enum('jenis_kelamin', [
                'Laki-laki',
                'Perempuan'
            ])->nullable()->after('nip');
            $table->string('tempat_lahir')->nullable()->after('jenis_kelamin');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            // Pekerjaan
            $table->string('jabatan')->nullable()->after('tanggal_lahir');
            // Instansi
            $table->string('nama_instansi')->nullable()->after('jabatan');
            $table->text('alamat_instansi')->nullable()->after('nama_instansi');
            // Kontak
            $table->string('no_hp')->nullable()->after('alamat_instansi');
            $table->text('alamat')->nullable()->after('no_hp');
            // Upload
            $table->string('foto_profil')->nullable()->after('alamat');
            $table->string('tanda_tangan')->nullable()->after('foto_profil');
            // Status
            $table->enum('status', [
                'Aktif',
                'Nonaktif'
            ])->default('Aktif')->after('role');
            // Soft Delete
            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropSoftDeletes();

            $table->dropColumn([
                'nama_lengkap',
                'nip',
                'jenis_kelamin',
                'tempat_lahir',
                'tanggal_lahir',
                'jabatan',
                'nama_instansi',
                'alamat_instansi',
                'no_hp',
                'alamat',
                'foto_profil',
                'tanda_tangan',
                'status',
            ]);

        });
    }
};
