<?php

use Faker\Factory as Faker;

class GuardiansTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		$initial_mobile_no = 1558131064;

		foreach(range(1,90) as $index) :

			$initial_mobile_no++;

			Guardian::create([
				'student_id'			=> $index,
				'father_name'			=> $faker->name,
				'mother_name'			=> $faker->name,
				'guardian_name'			=> $faker->name,
				'father_occupation'		=> array_rand(['Engineer' => 1, 'Doctor' => 2, 'Farmer' => 3]),
				'mother_occupation'		=> array_rand(['Engineer' => 1, 'Doctor' => 2, 'House Wife' => 3]),
				'guardian_occupation'	=> array_rand(['Engineer' => 1, 'Doctor' => 2, 'Farmer' => 3]),
				'father_mobile'			=> $faker->phoneNumber,
				'mother_mobile'			=> $faker->phoneNumber,
				'guardian_mobile'		=> '0' . $initial_mobile_no,
				'guardian_email'		=> $faker->email,
				'guardian_income'		=> rand(10000, 15000),
				'relation'				=> array_rand(['Uncle' => 1, 'Father' => 2, 'Mother' => 3])
			]);

		endforeach;

	}

}