<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePassPercentageValuesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('pass_percentage_values', function($table)
		{
			$table->increments('id');
			$table->integer('classe_id')->unsigned();
			$table->string('name');
			$table->integer('percentage_pass_val')->unsigned();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('pass_percentage_values');
	}

}
