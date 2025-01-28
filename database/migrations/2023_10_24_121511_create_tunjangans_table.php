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
        Schema::create('tunjangans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id');
            $table->float('tingkat_disiplin');
            $table->float('tingkat_kinerja');
            $table->float('disiplin');
            $table->float('kinerja');
            $table->float('akumulasi');
            $table->integer('beban_kerja');
            $table->integer('prestasi_kerja');
            $table->integer('kondisi_kerja')->nullable();
            $table->float('ketangkasan')->nullable();
            $table->integer('besaran_tpp');
            $table->integer('pph')->nullable();
            $table->integer('iwp');
            $table->integer('jumlah_diterima');
            $table->enum('status', ['sudah', 'belum'])->default('belum');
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
        Schema::dropIfExists('tunjangans');
    }
};
