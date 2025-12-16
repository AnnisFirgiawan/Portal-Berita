<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beritas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('ID Penulis');
            $table->unsignedBigInteger('validator_id')->nullable()->comment('ID Validator');
            $table->string('judul_berita');
            $table->text('isi_berita');
            $table->string('kategori');
            $table->string('hashtags')->nullable();
            $table->integer('viewed')->default(0);
            $table->timestamp('tanggal_publikasi')->nullable();
            $table->smallInteger('status')->default(1)->comment('1=Menunggu validasi, 2=Sudah dipublikasi');
            $table->timestamps();
            $table->softDeletes();
            
            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('validator_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beritas');
    }
};