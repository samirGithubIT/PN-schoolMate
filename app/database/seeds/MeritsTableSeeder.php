<?php

class MeritsTableSeeder extends Seeder {

	public function run() {

		foreach(range(1,40) as $academicinfo_id) :

			if(($academicinfo_id >= 1 && $academicinfo_id <= 10) || ($academicinfo_id >= 31 && $academicinfo_id <= 40)) :
			
				if($academicinfo_id >= 1 && $academicinfo_id <= 10) :
					$low = 1;
					$high = 1;
					$total_initial = 200;
					$total_final = 300;
				endif;	

				if($academicinfo_id >= 31 && $academicinfo_id <= 40) :
					$low = 2;
					$high = 2;
					$total_initial = 700;
					$total_final = 1000;					
				endif;			

				foreach(range($low,$high) as $configmerit_id) :

					Merit::create([
						'configmerit_id'	=> $configmerit_id,
						'academicinfo_id'	=> $academicinfo_id,
						'total_mark'		=> rand($total_initial, $total_final),
						'gpa'				=> array_rand([3.50 => 'B', 4.00 => 'A-', 4.50 => 'A', 5.00 => 'A+']),
						'pass'				=> 1
					]);

				endforeach;	

			endif;	

		endforeach;

	}

}