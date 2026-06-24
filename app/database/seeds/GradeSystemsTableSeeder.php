<?php

class GradeSystemsTableSeeder extends Seeder {

	public function run() {

		foreach(range(1,1) as $index) :

			GradeSystem::create([
				'name' => 'Global Letter Grade',
				'status' => 1
			]);

		endforeach;

	}

}