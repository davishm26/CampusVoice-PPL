<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            if (!Schema::hasColumn('laporans', 'bukti_penyelesaian')) {
                $table->string('bukti_penyelesaian')->nullable()->after('berkas_ukuran');
            }
            if (!Schema::hasColumn('laporans', 'bukti_penyelesaian_nama')) {
                $table->string('bukti_penyelesaian_nama')->nullable()->after('bukti_penyelesaian');
            }
            if (!Schema::hasColumn('laporans', 'bukti_penyelesaian_ukuran')) {
                $table->string('bukti_penyelesaian_ukuran')->nullable()->after('bukti_penyelesaian_nama');
            }
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $cols = [];
            foreach (['bukti_penyelesaian', 'bukti_penyelesaian_nama', 'bukti_penyelesaian_ukuran'] as $col) {
                if (Schema::hasColumn('laporans', $col)) {
                    $cols[] = $col;
                }
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
