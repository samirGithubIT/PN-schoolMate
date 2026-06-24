<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInventoriesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('inventories', function($table)
		{
			$table->increments('id');
			$table->string('name')->unique();
			$table->string('shortname')->unique();
			$table->integer('usable')->default(0);
			$table->integer('repairable')->default(0);
			$table->integer('damages')->default(0);
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('inventories');
	}

}
