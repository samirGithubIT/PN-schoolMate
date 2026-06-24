<?php

use Faker\Factory as Faker;

class StudentsTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		foreach(range(1,90) as $index) :

			Student::create([
				'name'				=> $faker->name,
				'gender'			=> rand(1,2),
				'date_of_birth'		=> $faker->date,
				'religion'			=> array_rand(['Islam' => 1, 'Hindu' => 2, 'Christian' => 3, 'Buddhist' => 4]),
				'mobile'			=> $faker->phoneNumber,
				'email'				=> $faker->email,
				'status'			=> 1
			]);

		endforeach;	

	}

}