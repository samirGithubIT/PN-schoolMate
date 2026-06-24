<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAcademicInfosTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('academic_infos', function($table)
		{
			$table->increments('id');
			$table->integer('student_id')->unsigned();
			$table->integer('classe_id')->unsigned();
			$table->integer('department_id')->unsigned();
			$table->integer('section_id')->unsigned();
			$table->integer('shift_id')->unsigned();
			$table->integer('academic_year')->unsigned();
			$table->integer('roll')->unsigned();
			$table->boolean('status')->default(1); // 0 = inactive / past, 1 = active / current / running student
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
		Schema::connection('school')->drop('academic_infos');
	}

}
