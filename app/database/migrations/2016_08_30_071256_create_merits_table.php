<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMeritsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('merits', function($table)
		{
			$table->increments('id');
			$table->integer('configmerit_id')->unsigned();
			$table->integer('academicinfo_id')->unsigned();
			$table->decimal('total_mark', 15, 2)->unsigned();
			$table->decimal('gpa', 15, 2)->unsigned();
			$table->boolean('pass'); // 0 = fail, 1 = pass
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('merits');
	}

}
