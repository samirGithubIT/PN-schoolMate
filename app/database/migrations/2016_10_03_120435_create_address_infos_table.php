<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAddressInfosTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('address_infos', function($table)
		{
			$table->increments('id');
			$table->integer('student_id')->unsigned();
			$table->string('village')->nullable();
			$table->string('post_office')->nullable();
			$table->string('postal_code')->nullable();
			$table->string('thana')->nullable();
			$table->string('district')->nullable();
			$table->string('division')->nullable();
			$table->string('country')->nullable();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('address_infos');
	}

}
