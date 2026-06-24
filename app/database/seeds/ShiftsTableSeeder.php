<?php

class ShiftsTableSeeder extends Seeder {

	public function run() {

		$shifts = ['Common','Day','Night'];

		foreach(range(0,2) as $index) :

			Shift::create([
				'name' => $shifts[$index]
			]);

		endforeach;	

	}

}


?>