<?php

use Faker\Factory as Faker;

class AcademicInfosTableSeeder extends Seeder {

	public function run() {

		$faker = Faker::create();

		foreach(range(1,90) as $student_id) :

			if($student_id >= 1 && $student_id <= 10) :
				$classe_id		= 1;
				$department_id	= 1;
				$section_id		= 1;
				$shift_id		= 1;
			endif;	

			if($student_id >= 11 && $student_id <= 20) :
				$classe_id		= 2;
				$department_id	= 1;
				$section_id		= 1;
				$shift_id		= 1;
			endif;	

			if($student_id >= 21 && $student_id <= 30) :
				$classe_id		= 3;
				$department_id	= 1;
				$section_id		= 1;
				$shift_id		= 1;
			endif;		

			if($student_id >= 31 && $student_id <= 40) :
				$classe_id		= 4;
				$department_id	= 2;
				$section_id		= 1;
				$shift_id		= 1;
			endif;	

			if($student_id >= 41 && $student_id <= 50) :
				$classe_id		= 4;
				$department_id	= 3;
				$section_id		= 1;
				$shift_id		= 1;
			endif;		

			if($student_id >= 51 && $student_id <= 60) :
				$classe_id		= 4;
				$department_id	= 4;
				$section_id		= 1;
				$shift_id		= 1;
			endif;	

			if($student_id >= 61 && $student_id <= 70) :
				$classe_id		= 5;
				$department_id	= 2;
				$section_id		= 1;
				$shift_id		= 1;
			endif;		

			if($student_id >= 71 && $student_id <= 80) :
				$classe_id		= 5;
				$department_id	= 3;
				$section_id		= 1;
				$shift_id		= 1;
			endif;	

			if($student_id >= 81 && $student_id <= 90) :
				$classe_id		= 5;
				$department_id	= 4;
				$section_id		= 1;
				$shift_id		= 1;
			endif;		

			if($student_id <= 10) :
				$roll = $student_id;
			endif;	

			if($student_id > 10) :
				$roll = ceil($student_id%10);
				if($roll == 0) :
					$roll = 10;
				endif;	
			endif;			

			AcademicInfo::create([
				'student_id'	=> $student_id,
				'classe_id'		=> $classe_id,
				'department_id'	=> $department_id,
				'section_id'	=> $section_id,
				'shift_id'		=> $shift_id,
				'academic_year'	=> 2016,
				'roll'			=> $roll,
				'status'		=> 1
			]);

		endforeach;

	}

}