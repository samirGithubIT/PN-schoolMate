<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConfigMessagesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('config_messages', function($table)
		{
			$table->increments('id');
			$table->integer('type')->unsigned(); // 1=Guardian, 2=Employee, 3=Attendance, 4=Result, 5=Phonebook
			$table->text('sms_content');
			$table->integer('sms_count')->unsigned();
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
		Schema::connection('school')->drop('config_messages');
	}

}
