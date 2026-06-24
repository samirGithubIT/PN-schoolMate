<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSchoolsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('schools', function($table)
		{
			$table->increments('id');
			$table->string('name')->unique();
			$table->string('phone')->unique();
			$table->string('logo');
			$table->string('highest_post');
			$table->string('signature');
			$table->string('address');
			$table->string('website');
			$table->string('database')->unique();
			$table->boolean('studentpanel')->default(1); // 0 = closed, 1 = open	
			$table->string('studentpanel_password');
			$table->string('sms_username')->unique()->nullable();
			$table->string('sms_password')->nullable();			
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('schools');
	}

}
