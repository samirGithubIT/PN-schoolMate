<?php

class DesignationsTableSeeder extends Seeder {

	public function run() {

		$designations = ['Vice Chairman', 'Office Assistant','Headmaster', 'Asst. Teacher'];

		foreach(range(0,3) as $index) :

			Designation::create([
				'name' => $designations[$index],
				'designationcategory_id' => $index + 1
			]);

		endforeach;

	}

}