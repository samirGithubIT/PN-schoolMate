<?php

class XmparticlesTableSeeder extends Seeder {

	public function run() {

		$name = ['Class Test', 'Written', 'Objective', 'Practical'];
		$short_name = ['CT', 'WR', 'MCQ', 'PR'];
		$total = [10, 50, 30, 10];
		$pass = [5, 17, 10, 5];

		foreach(range(0,3) as $index) :

			Xmparticle::create([
				'name' => $name[$index],
				'short_name' => $short_name[$index],
				'total' => $total[$index],
				'pass' => $pass[$index]
			]);

		endforeach;

	}

}