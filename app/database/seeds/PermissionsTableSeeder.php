<?php

use Faker\Factory as Faker;



class PermissionsTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		$permissions = Esm::$permissions;

		foreach($permissions as $permission) :

			if($lastPos = strpos($permission, '.')) :
				$display_name = substr($permission, $lastPos+1);
				$display_name = str_replace('_', ' ', $display_name);
				$display_name = ucfirst($display_name);
			else :
				$display_name = ucfirst($permission);	
			endif;				

			Permission::create([

				'name'			=> $permission,
				'display_name'	=> $display_name

			]);

		endforeach;

	}

}