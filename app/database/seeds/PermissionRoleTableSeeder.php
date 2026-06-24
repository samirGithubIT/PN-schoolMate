<?php

use Faker\Factory as Faker;



class PermissionRoleTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		foreach(range(1,1) as $role_id) :

			foreach(range(1, 30) as $permission_id) :

					PermissionRole::create([

						'permission_id'	=> $permission_id,
						'role_id'		=> $role_id

					]);

			endforeach;

		endforeach;

	}

}