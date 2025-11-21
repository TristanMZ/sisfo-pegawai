<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('karyawan', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique();
            $table->string('nama_karyawan');
            $table->decimal('gaji_karyawan', 12, 2);
            $table->text('alamat');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->unsignedBigInteger('departemen_id')->nullable();
            $table->timestamps();
            
            $table->foreign('departemen_id')
                  ->references('id')
                  ->on('departemen')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('karyawan');
    }
};