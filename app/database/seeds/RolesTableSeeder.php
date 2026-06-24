<?php

use Faker\Factory as Faker;



class RolesTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		$roles = ['School Admin'];

		foreach($roles as $role) :

			Role::create([

				'name'			=> $role

			]);

		endforeach;

	}

}