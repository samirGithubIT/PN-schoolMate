<?php

class ParentSubjectsTableSeeder extends Seeder {

	public function run() {

		$name = ['Bangla', 'English'];
		$short_name = ['BAN', 'ENG'];

		foreach(range(0, 1) as $index) :

			ParentSubject::create([
				'name'		=> $name[$index],
				'short_name'=> $short_name[$index]
			]);

		endforeach;

	}

}

?>