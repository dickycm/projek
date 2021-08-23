<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenuTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menu', function (Blueprint $table) {
            $table->bigInteger('id', true)->comment('primary');
            $table->bigInteger('sub_id')->default(0)->comment('foreign, tabel sendiri');
            $table->integer('domain_id')->default(0)->comment('foreign, tabel m_domain');
            $table->string('nama_menu', 100);
            $table->bigInteger('set_urutan')->comment('nomor urut');
            $table->text('slug');
            $table->integer('tayang')->default(1);
            $table->integer('default')->default(0);
            $table->integer('jenis')->default(1);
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
        Schema::dropIfExists('menu');
    }
}
