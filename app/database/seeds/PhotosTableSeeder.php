<?php

use Faker\Factory as Faker;

class PhotosTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		foreach(range(1,90) as $student_id) :

			Photo::create([
				'student_id'	=> $student_id,
				'photo'			=> $faker->imageUrl(200, 200)
			]);

		endforeach;

	}

}