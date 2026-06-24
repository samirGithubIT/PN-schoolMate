<?php

class DepartmentsTableSeeder extends Seeder {

	public function run() {

		$departments = ['Common','Science','Business Studies','Humanities'];

		foreach(range(0,3) as $index) :

			Department::create([
				'name'	=> $departments[$index]
			]);

		endforeach;

	}

}

?>