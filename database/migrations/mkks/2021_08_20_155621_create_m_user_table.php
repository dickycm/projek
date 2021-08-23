<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('m_user', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->integer('domain_id');
            $table->string('uuid')->nullable()->unique('m_user_uuid_key');
            $table->string('npsn')->nullable();
            $table->string('nama')->nullable();
            $table->string('username')->nullable()->unique('m_user_username_key');
            $table->string('email')->nullable()->unique('m_user_email_key1');
            $table->string('group_code')->nullable();
            $table->text('akses_menu')->nullable();
            $table->bigInteger('siswa_id_um')->nullable();
            $table->timestamp('dibuat_tgl')->nullable();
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
        Schema::dropIfExists('m_user');
    }
}
