<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClasseSubjectTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('classe_subject', function($table)
		{
			$table->increments('id');
			$table->integer('classe_id')->unsigned();
			$table->integer('department_id')->unsigned();
			$table->integer('subject_id')->unsigned();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('classe_subject');
	}

}
