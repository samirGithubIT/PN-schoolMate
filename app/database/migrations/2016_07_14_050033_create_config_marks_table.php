<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConfigMarksTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('config_marks', function($table)
		{
			$table->increments('id');
			$table->integer('academic_year')->unsigned();
			$table->integer('classe_id')->unsigned();
			$table->integer('department_id')->unsigned();
			$table->integer('section_id')->unsigned();
			$table->integer('exam_id')->unsigned();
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
		Schema::connection('school')->drop('config_marks');
	}

}
