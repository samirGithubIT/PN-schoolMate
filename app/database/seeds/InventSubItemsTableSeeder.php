<?php

use Faker\Factory as Faker;

class InventSubItemsTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		foreach(range(1,10) as $index) :

			$inventory_id = rand(1,3);
			$tag = $index;
			if($index >= 1 && $index <= 5) :
				$inventory_id = 1;
				$tag = $index;
			elseif($index >= 6 && $index <= 8) :
				$inventory_id = 2;	
				$tag = $index - 5;						
			elseif($index >= 9 && $index <= 10) :
				$inventory_id = 3;
				$tag = $index - 8;				
			else :
				$inventory_id = 1;
				$tag = $index;				
			endif;

			$shortname = ['TBL', 'CHR', 'FAN'];

			$icost_id = $inventory_id; 

			InventSubItem::create([

				'inventory_id'	=> $inventory_id,
				'icost_id'		=> $icost_id,
				'identifier_tag'=> $shortname[$inventory_id-1] . '-' . $icost_id . '-' . $tag,
				'status'		=> rand(0,2)

			]);

		endforeach;

	}

}