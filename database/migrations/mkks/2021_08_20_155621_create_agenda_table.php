<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgendaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('agenda', function (Blueprint $table) {
            $table->bigInteger('id', true)->comment('primary');
            $table->string('judul', 255);
            $table->text('deskripsi')->nullable();
            $table->timestamp('waktu_agenda');
            $table->text('slug');
            $table->string('type')->nullable();
            $table->text('images')->nullable();
            $table->integer('status_konten')->nullable();
            $table->timestamp('jadwal_tayang')->nullable();
            $table->integer('tayang')->default(1);
            $table->integer('moderator')->default(1);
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
        Schema::dropIfExists('agenda');
    }
}
