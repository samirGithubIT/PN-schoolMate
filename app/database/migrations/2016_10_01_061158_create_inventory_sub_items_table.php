<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInventorySubItemsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('inventory_sub_items', function($table)
		{
			$table->increments('id');
			$table->integer('inventory_id')->unsigned();
			$table->integer('icost_id')->unsigned();
			$table->string('identifier_tag')->unique();
			$table->integer('status')->default(1);
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('inventory_sub_items');
	}

}
