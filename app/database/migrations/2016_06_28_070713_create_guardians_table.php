<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGuardiansTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('guardians', function($table)
		{
			$table->increments('id');

			$table->integer('student_id')->unsigned();

			$table->string('father_name')->nullable();
			$table->string('mother_name')->nullable();
			$table->string('guardian_name')->nullable();

			$table->string('father_occupation')->nullable();
			$table->string('mother_occupation')->nullable();
			$table->string('guardian_occupation')->nullable();

			$table->string('father_mobile')->nullable();
			$table->string('mother_mobile')->nullable();
			$table->string('guardian_mobile')->nullable();

			$table->string('guardian_email')->nullable();
			$table->decimal('guardian_income',15,2)->unsigned()->nullable();
			$table->string('relation')->nullable();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('guardians');
	}

}
