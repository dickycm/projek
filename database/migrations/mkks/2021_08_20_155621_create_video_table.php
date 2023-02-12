<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVideoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('video', function (Blueprint $table) {
            $table->bigInteger('id', true)->comment('primary');
            $table->string('judul', 100);
            $table->text('video');
            $table->text('deskripsi');
            $table->text('cover');
            $table->text('slug');
            $table->bigInteger('status_konten')->nullable();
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
        Schema::dropIfExists('video');
    }
}
