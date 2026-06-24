<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIcostsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::connection('school')->create('icosts', function($table)
		{
			$table->increments('id');
			$table->integer('inventory_id')->unsigned();
			$table->date('date');
			$table->integer('quantity')->unsigned();
			$table->decimal('per_unit_price', 15, 2)->unsigned();
			$table->decimal('total_cost', 15, 2)->unsigned();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::connection('school')->drop('icosts');
	}

}
