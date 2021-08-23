<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGaleriAlbumTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('galeri_album', function (Blueprint $table) {
            $table->bigInteger('id', true)->comment('primary');
            $table->integer('domain_id')->comment('foreign, tabel m_domain');
            $table->string('judul');
            $table->text('deskripsi');
            $table->text('slug');
            $table->integer('moderator')->default(0);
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
        Schema::dropIfExists('galeri_album');
    }
}
