<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePhonebooksTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('phonebooks', function($table)
		{
			$table->increments('id');
			$table->integer('phonebookcategory_id')->unsigned();
			$table->string('contact_name');
			$table->string('mobile_no')->unique();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('phonebooks');
	}

}
