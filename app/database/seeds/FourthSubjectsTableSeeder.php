<?php

class FourthSubjectsTableSeeder extends Seeder {

	public function run() {

		foreach(range(31, 90) as $index) :

			FourthSubject::create([
				'academicinfo_id'	=> $index,
				'subject_id'		=> rand(9, 12)
			]);

		endforeach;

	}

}