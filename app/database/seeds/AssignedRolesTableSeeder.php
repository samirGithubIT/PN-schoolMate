<?php

use Faker\Factory as Faker;



class AssignedRolesTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		foreach(range(1,1) as $index) :

			AssignedRole::create([

				'user_id'	=> $index+1,
				'role_id'	=> $index

			]);

		endforeach;

	}

}