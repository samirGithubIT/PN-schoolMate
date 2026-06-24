<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGradeSystemsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('grade_systems', function($table)
		{
			$table->increments('id');
			$table->string('name')->unique(); 
			$table->boolean('status')->default(0); // 0 = inactive, 1 = active
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('grade_systems');
	}

}
