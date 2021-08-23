<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGaleriDetailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('galeri_detail', function (Blueprint $table) {
            $table->bigInteger('id', true)->comment('primary');
            $table->bigInteger('galeri_album_id')->comment('foreign, tabel galeri_album');
            $table->integer('domain_id')->default(0)->comment('foreign, tabel m_domain');
            $table->string('judul');
            $table->text('gambar');
            $table->text('deskripsi');
            $table->integer('tayang')->default(0);
            $table->integer('cover')->default(0);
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
        Schema::dropIfExists('galeri_detail');
    }
}
