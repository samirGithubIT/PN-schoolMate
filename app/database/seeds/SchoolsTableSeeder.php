<?php

use Faker\Factory as Faker;

class SchoolsTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		foreach(range(1,1) as $index) :

			School::create([
				'name'					=> 'Rajshahi Model School & College',
				'phone'					=> '+880123456789',
				'logo'					=> $faker->imageUrl(200, 100),
				'highest_post'			=> 'Headmaster',
				'signature'				=> $faker->imageUrl(200, 100),
				'address'				=> 'Laxmipur, Rajshahi',
				'website'				=> 'www.rajmodel.com',
				'database'				=> 'school_demo',
				'studentpanel_password'	=> '5701',
				'sms_username'			=> 'test',
				'sms_password'			=> 'test777'
			]);

		endforeach;

	}

}

?>