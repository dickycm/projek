<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArtikelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('artikel', function (Blueprint $table) {
            $table->string('judul', 255)->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('slug')->nullable();
            $table->integer('status_konten')->nullable();
            $table->text('images')->nullable();
            $table->string('type')->nullable();
            $table->timestamp('jadwal_tayang')->nullable();
            $table->bigInteger('id', true);
            $table->integer('moderator')->default(0);
            $table->integer('tayang')->default(0);
            $table->bigInteger('dibuat_oleh')->nullable();
            $table->timestamp('dibuat_tgl')->nullable();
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
        Schema::dropIfExists('artikel');
    }
}
