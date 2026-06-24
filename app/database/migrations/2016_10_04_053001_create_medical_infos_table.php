<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMedicalInfosTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('medical_infos', function($table)
		{
			$table->increments('id');
			$table->integer('student_id')->unsigned();
			$table->string('height')->nullable();
			$table->string('weight')->nullable();
			$table->string('eye_color')->nullable();
			$table->string('blood_group')->nullable();
			$table->string('special_disease')->nullable();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('medical_infos');
	}

}
