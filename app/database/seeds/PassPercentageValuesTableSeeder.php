<?php

class PassPercentageValuesTableSeeder extends Seeder {

	public function run() {

		foreach(range(1, 5) as $index) :

			PassPercentageValue::create([
				'classe_id'				=> $index,
				'name'					=> 'Default thirty percent pass',
				'percentage_pass_val'	=> 33,
			]);

		endforeach;

	}

}

?>