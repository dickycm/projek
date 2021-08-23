<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBlastsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('blasts', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->bigInteger('domain_id')->nullable();
            $table->bigInteger('parent_id')->nullable();
            $table->bigInteger('external_id')->nullable();
            $table->string('table_source')->nullable();
            $table->timestamp('dibuat_tgl')->nullable();
            $table->bigInteger('dibuat_oleh')->nullable();
            $table->timestamp('diubah_tgl')->nullable();
            $table->bigInteger('diubah_oleh')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('blasts');
    }
}
