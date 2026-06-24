<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateClassesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('classes', function($table)
		{
			$table->increments('id');
			$table->string('name')->unique();
			$table->boolean('has_optional_subject'); // 0 = has not, 1 = has
			$table->integer('meritlist'); // 1 = Mark Based, 2 = GPA Based
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('classes');
	}

}
