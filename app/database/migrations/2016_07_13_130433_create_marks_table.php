<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMarksTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('marks', function($table)
		{
			$table->increments('id');
			$table->integer('academicinfo_id')->unsigned();
			$table->integer('configmark_id')->unsigned();			
			$table->integer('xmparticle_id')->unsigned();
			$table->decimal('mark', 15, 2)->unsigned();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('marks');
	}

}
