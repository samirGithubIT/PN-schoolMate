<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateXmparticlesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('xmparticles', function($table)
		{
			$table->increments('id');
			$table->string('name')->unique();
			$table->string('short_name')->unique();
			$table->integer('total')->unsigned();
			$table->integer('pass')->unsigned();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('xmparticles');
	}

}
