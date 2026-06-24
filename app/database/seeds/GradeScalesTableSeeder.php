<?php

class GradeScalesTableSeeder extends Seeder {

	public function run() {

		$letter_grades = ['A+', 'A', 'A-', 'B', 'C', 'D', 'F'];
		$grade_numbers = [80, 70, 60, 50, 40, 33, 0];
		$points = [5.00, 4.00, 3.50, 3.00, 2.00, 1.00, 0];
		$range_lows = [80, 70, 60, 50, 40, 33, 0];
		$range_highs = [100, 79, 69, 59, 49, 39, 32];
		$gpa_lows = [5.00, 4.00, 3.50, 3.00, 2.00, 1.00, 0];
		$gpa_highs = [5.00, 4.99, 3.99, 3.49, 2.99, 1.99, 0.0];

		foreach(range(0,6) as $index) :

			GradeScale::create([
				'gradesystem_id'	=> 1,
				'letter_grade'		=> $letter_grades[$index],
				'grade_number'		=> $grade_numbers[$index],
				'point'				=> $points[$index],
				'range_low'			=> $range_lows[$index],
				'range_high'		=> $range_highs[$index],
				'gpa_low'			=> $gpa_lows[$index],
				'gpa_high'			=> $gpa_highs[$index]
			]);

		endforeach;

	}

}