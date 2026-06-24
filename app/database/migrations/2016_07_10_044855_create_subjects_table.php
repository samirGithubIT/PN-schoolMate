<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSubjectsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('subjects', function($table)
		{
			$table->increments('id');
			$table->string('name')->unique();
			$table->string('short_name')->unique();
			$table->boolean('optional'); // 0 = major, 1 = optional
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('subjects');
	}

}
