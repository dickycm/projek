<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBeritaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('berita', function (Blueprint $table) {
            $table->bigInteger('id', true)->comment('primary');
            $table->string('judul', 255);
            $table->text('deskripsi');
            $table->text('slug');
            $table->integer('status_konten')->nullable();
            $table->text('images')->nullable();
            $table->string('type')->nullable();
            $table->timestamp('jadwal_tayang')->nullable();
            $table->integer('moderator')->default(0);
            $table->integer('tayang')->default(0);
            $table->bigInteger('dibuat_oleh');
            $table->timestamp('dibuat_tgl');
            $table->bigInteger('diubah_oleh')->nullable();
            $table->timestamp('diubah_tgl')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('berita');
    }
}
