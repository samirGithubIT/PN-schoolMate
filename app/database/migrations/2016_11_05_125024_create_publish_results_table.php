<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePublishResultsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('publish_results', function($table)
		{
			$table->increments('id');
			$table->integer('academic_year')->unsigned();
			$table->integer('classe_id')->unsigned();
			$table->integer('exam_id')->unsigned();
			$table->date('publish_date');
			$table->date('close_date');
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
		Schema::connection('school')->drop('publish_results');
	}

}
