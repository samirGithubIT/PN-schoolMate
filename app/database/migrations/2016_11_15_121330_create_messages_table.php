<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMessagesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('messages', function($table)
		{
			$table->increments('id');
			$table->integer('configmessage_id')->unsigned();
			$table->integer('receiver_id')->unsigned(); // Type: Guardian->academicinfo_id, Employee->id, Attendance->academicinfo_id, Result->academicinfo_id, Phonebook->id 
			$table->string('mobile_no');
			$table->boolean('status');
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
		Schema::connection('school')->drop('messages');
	}

}
