<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableImages extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
        Schema::create('images', function($table){
            $table->increments('id');
            $table->integer('user_id');
            $table->string('file_name');
            $table->string('file_extn', 5);
            $table->integer('file_size');
            $table->string('seo_name');
            $table->string('folder');
            $table->enum('status', ['active', 'inactive', 'deleted'])->default('inactive');
            $table->timestamps();
        });
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
        // Schema::drop('images');
	}

}
