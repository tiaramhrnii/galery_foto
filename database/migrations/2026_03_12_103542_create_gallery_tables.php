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
        // 1. Tabel User
        Schema::create('user', function (Blueprint $table) {
            $table->integer('UserID')->primary()->autoIncrement();
            $table->string('Username', 255);
            $table->string('Password', 255);
            $table->string('Email', 255);
            $table->string('NamaLengkap', 255);
            $table->text('Alamat');
            $table->timestamps();
        });

        // 2. Tabel Album
        Schema::create('album', function (Blueprint $table) {
            $table->integer('AlbumID')->primary()->autoIncrement();
            $table->string('NamaAlbum', 255);
            $table->text('Deskripsi');
            $table->date('TanggalDibuat');
            $table->integer('UserID');
            $table->foreign('UserID')->references('UserID')->on('user')->onDelete('cascade');
            $table->timestamps();
        });

        // 3. Tabel Foto
        Schema::create('foto', function (Blueprint $table) {
            $table->integer('FotoID')->primary()->autoIncrement();
            $table->string('JudulFoto', 255);
            $table->text('DeskripsiFoto');
            $table->date('TanggalUnggah');
            $table->string('LokasiFile', 255);
            $table->integer('AlbumID');
            $table->integer('UserID');
            $table->foreign('AlbumID')->references('AlbumID')->on('album')->onDelete('cascade');
            $table->foreign('UserID')->references('UserID')->on('user')->onDelete('cascade');
            $table->timestamps();
        });

        // 4. Tabel Komentar Foto
        Schema::create('komentarfoto', function (Blueprint $table) {
            $table->integer('KomentarID')->primary()->autoIncrement();
            $table->integer('FotoID');
            $table->integer('UserID');
            $table->text('IsiKomentar');
            $table->date('TanggalKomentar');
            $table->foreign('FotoID')->references('FotoID')->on('foto')->onDelete('cascade');
            $table->foreign('UserID')->references('UserID')->on('user')->onDelete('cascade');
            $table->timestamps();
        });

        // 5. Tabel Like Foto
        Schema::create('likefoto', function (Blueprint $table) {
            $table->integer('LikeID')->primary()->autoIncrement();
            $table->integer('FotoID');
            $table->integer('UserID');
            $table->date('TanggalLike');
            $table->foreign('FotoID')->references('FotoID')->on('foto')->onDelete('cascade');
            $table->foreign('UserID')->references('UserID')->on('user')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('likefoto');
        Schema::dropIfExists('komentarfoto');
        Schema::dropIfExists('foto');
        Schema::dropIfExists('album');
        Schema::dropIfExists('user');
    }
};