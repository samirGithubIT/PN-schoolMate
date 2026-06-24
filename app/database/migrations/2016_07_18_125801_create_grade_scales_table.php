<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGradeScalesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('grade_scales', function($table)
		{
			$table->increments('id');
			$table->integer('gradesystem_id')->unsigned();
			$table->string('letter_grade');
			$table->decimal('grade_number', 15, 2)->unsigned();
			$table->decimal('point', 15, 2)->unsigned();
			$table->decimal('range_low', 15, 2)->unsigned();
			$table->decimal('range_high', 15, 2)->unsigned();
			$table->decimal('gpa_low', 15, 2)->unsigned();
			$table->decimal('gpa_high', 15, 2)->unsigned();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('grade_scales');
	}

}
