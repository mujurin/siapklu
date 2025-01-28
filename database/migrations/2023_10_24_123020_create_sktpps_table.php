<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sktpps', function (Blueprint $table) {
            $table->id();
            $table->integer('kode')->unique();
            $table->integer('opd_id');
            $table->integer('basic_tpp');
            $table->integer('beban_kerja');
            $table->integer('prestasi_kerja');
            $table->integer('tempat_bertugas')->nullable();
            $table->integer('kondisi_kerja')->nullable();
            $table->integer('kelengkapan_profesi')->nullable();
            $table->integer('obyektif_lainya')->nullable();
            $table->integer('pagu_tpp');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sktpps');
    }
};
