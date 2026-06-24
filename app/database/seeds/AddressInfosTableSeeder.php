<?php

use Faker\Factory as Faker;

class AddressInfosTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		foreach(range(1,90) as $student_id) :

			$district_division = array_rand(['Rajshahi' => 1, 'Chittagong' => 2, 'Dhaka' => 3]);

			AddressInfo::create([
				'student_id'	=> $student_id,
				'village'		=> array_rand(['Sonargao' => 1, 'Pahartoli' => 2, 'Nilbonogram' => 3]),
				'post_office'	=> array_rand(['Rajshahi Court' => 1, 'Boddar Hat' => 2, 'Kornofuli' => 3]),
				'postal_code'	=> array_rand([6201 => 1, 3290 => 2, 5678 => 3]),
				'thana'			=> array_rand(['Rajpara' => 1, 'Raozan' => 2, 'Siroil' => 3]),
				'district'		=> $district_division,
				'division'		=> $district_division,
				'country'		=> 'Bangladesh'
			]);

		endforeach;	

	}

}