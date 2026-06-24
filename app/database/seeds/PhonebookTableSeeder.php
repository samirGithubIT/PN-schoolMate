<?php

use Faker\Factory as Faker;

class PhonebookTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		foreach(range(1,30) as $index) :

			Phonebook::create([
				'phonebookcategory_id'	=> rand(1,2),
				'contact_name'			=> $faker->name,
				'mobile_no'				=> $faker->phoneNumber
			]);

		endforeach;

	}

}