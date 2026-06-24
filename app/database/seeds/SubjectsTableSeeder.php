<?php

class SubjectsTableSeeder extends Seeder {

	public function run() {
 
		$name = ['Bangla 1st Paper', 'Bangla 2nd Paper', 'English 1st Paper', 'English 2nd Paper', 'General Mathematics', 'Chemistry', 'Physical Education', 'Physics', 'Biology', 'Computer Studies', 'Higher Mathematics', 'Information & Communication Tecnology'];
		$short_name = ['Bang 1st', 'Bang 2nd', 'Eng 1st', 'Eng 2nd', 'General Math', 'CHM', 'Physical Edu', 'PHY', 'BIO', 'Computer', 'Higher Math', 'ICT'];

		$optional = 0;

		foreach(range(0, 11) as $index) :

			if($index > 7) :
				$optional = 1;
			endif;	

			Subject::create([
				'name' => $name[$index],
				'short_name' => $short_name[$index],
				'optional' => $optional
			]);

		endforeach;

	}

}

?>