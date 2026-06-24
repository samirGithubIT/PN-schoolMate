<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConfigXmparticlesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('config_exam_particles', function($table)
		{
			$table->increments('id');
			$table->integer('classe_id')->unsigned();
			$table->integer('department_id')->unsigned();
			$table->integer('subject_id')->unsigned();
			$table->integer('xmparticle_id')->unsigned();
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
		Schema::connection('school')->drop('config_exam_particles');
	}

}