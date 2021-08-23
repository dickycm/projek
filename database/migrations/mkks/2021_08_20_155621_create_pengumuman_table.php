<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePengumumanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->bigInteger('id', true)->comment('primary');
            $table->integer('domain_id')->default(0)->comment('foreign, tabel m_domain');
            $table->string('judul', 255)->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamp('jadwal_tayang')->comment('Untuk setting otomatis tampil di frontend template usernya');
            $table->text('slug');
            $table->integer('siswa_id_um_k')->nullable();
            $table->string('siswa_id_um')->nullable();
            $table->integer('tayang')->default(0);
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
        Schema::dropIfExists('pengumuman');
    }
}
