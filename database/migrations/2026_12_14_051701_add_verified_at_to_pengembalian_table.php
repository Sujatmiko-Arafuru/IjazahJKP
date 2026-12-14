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
        Schema::table('pengembalian', function (Blueprint $table) {
            $table->timestamp('foto_ijazah_verified_at')->nullable()->after('foto_ijazah_catatan');
            $table->timestamp('bukti_transkrip_verified_at')->nullable()->after('bukti_transkrip_catatan');
            $table->timestamp('sertifikat_profesi_verified_at')->nullable()->after('sertifikat_profesi_catatan');
            $table->timestamp('skpi_verified_at')->nullable()->after('skpi_catatan');
            $table->timestamp('kartu_ikapode_verified_at')->nullable()->after('kartu_ikapode_catatan');
            $table->timestamp('foto_wisuda_verified_at')->nullable()->after('foto_wisuda_catatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengembalian', function (Blueprint $table) {
            $table->dropColumn([
                'foto_ijazah_verified_at',
                'bukti_transkrip_verified_at',
                'sertifikat_profesi_verified_at',
                'skpi_verified_at',
                'kartu_ikapode_verified_at',
                'foto_wisuda_verified_at',
            ]);
        });
    }
};
