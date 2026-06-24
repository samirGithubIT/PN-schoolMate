<?php

class SectionsTableSeeder extends Seeder {

	public function run() {

		$sections = ['A','B','C'];

		foreach(range(0,2) as $index) :

			Section::create([
				'name' => $sections[$index]
			]);

		endforeach;	

	}

}


?>