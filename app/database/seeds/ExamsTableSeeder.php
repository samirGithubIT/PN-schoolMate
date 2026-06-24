<?php

class ExamsTableSeeder extends Seeder {

	public function run() {

		$exams = ['Half Yearly', 'Annual', 'Pre Test', 'Test'];

		foreach(range(0,3) as $index) :

			Exam::create([
				'name' => $exams[$index]
			]);

		endforeach;

	}

}