<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudentsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('students', function($table)
		{
			$table->increments('id');
			$table->string('name');
			$table->integer('gender')->nullable(); // 1 = male, 2 = female
			$table->date('date_of_birth')->nullable();
			$table->string('religion')->nullable();
			$table->string('mobile')->nullable();
			$table->string('email')->nullable();
			$table->boolean('status')->default(1); // 0 = inactive, 1 = active
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('students');
	}

}
