<?php

use Faker\Factory as Faker;

class InventoriesTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		foreach(range(0,2) as $index) :

			$name = ['Table', 'Chair', 'Fan'];
			$shortname = substr(strtoupper($name[$index]), 0, 3);

			$inventory_id = $index+1;

			$no_usable = InventSubItem::whereInventory_id($inventory_id)->whereStatus(1)->count();
			$no_repairable = InventSubItem::whereInventory_id($inventory_id)->whereStatus(2)->count();
			$no_damages = InventSubItem::whereInventory_id($inventory_id)->whereStatus(0)->count();

			Inventory::create([

				'name'		=> $name[$index],
				'shortname'	=> $shortname,
				'usable'	=> $no_usable,
				'repairable'=> $no_repairable,
				'damages'	=> $no_damages

			]);

		endforeach;

	}

}