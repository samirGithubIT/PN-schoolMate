<?php

use Faker\Factory as Faker;

class MedicalInfosTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		foreach(range(1,90) as $student_id) :

			MedicalInfo::create([
				'student_id'		=> $student_id,
				'height'			=> array_rand(['160cm' => 1, '145cm' => 2, '189cm' => 3]),
				'weight'			=> array_rand(['60kg' => 1, '75kg' => 2, '53kg' => 3]),
				'eye_color'			=> array_rand(['Black' => 1, 'Brown' => 2, 'Gray' => 3]),
				'blood_group'		=> array_rand(['A+' => 1, 'O+' => 2, 'A-' => 3]),
				'special_disease'	=> array_rand(['None' => 1, 'Blind' => 2])
			]);

		endforeach;

	}

}