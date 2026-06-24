<?php

use Faker\Factory as Faker;

class IcostsTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		foreach(range(1,3) as $index) :

			$quantity = rand(1, 5);

			if($index == 1) :
				$quantity = 5;
			endif;	

			if($index == 2) :
				$quantity = 3;
			endif;

			if($index == 3) :
				$quantity = 2;
			endif;					

			$per_unit_price = rand(15, 300);
			$total_cost = $quantity * $per_unit_price;

			Icost::create([

				'inventory_id'		=> $index,
				'date'				=> $faker->date,
				'quantity'			=> $quantity,
				'per_unit_price'	=> $per_unit_price,
				'total_cost'		=> $total_cost

			]);

		endforeach;

	}

}