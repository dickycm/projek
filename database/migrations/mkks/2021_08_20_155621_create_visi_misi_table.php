<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVisiMisiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('visi_misi', function (Blueprint $table) {
            $table->bigInteger('id', true)->comment('primary');
            $table->integer('domain_id')->default(0)->comment('foreign, tabel m_domain');
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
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
        Schema::dropIfExists('visi_misi');
    }
}
