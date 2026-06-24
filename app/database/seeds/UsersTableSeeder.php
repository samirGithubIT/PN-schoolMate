<?php

class UsersTableSeeder extends Seeder {

	public function run() {

		$name = ['admin', 'demo'];
		$school_id = [0, 1];
		$type = [1, 2];

		foreach(range(0,1) as $index) :

			User::create([
				'name'			=> $name[$index],
				'school_id'		=> $school_id[$index],
				'type'			=> $type[$index],
				'password'		=> Hash::make('dfordemo')
			]);

		endforeach;

	}

}

?>