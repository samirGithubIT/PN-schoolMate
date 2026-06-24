<?php

class ClasseSubjectTableSeeder extends Seeder {

	public function run() {

		foreach(range(1,5) as $classe_id) :

			$initial = 1;
			$final = 4;

			if($classe_id < 4) :
				$final = 1;
			endif;	
		
			foreach(range($initial,$final) as $department_id) :

				$start = 1;
				$end = 3;

				if($classe_id > 3) :
					$end = 12;
				endif;					

				foreach(range($start,$end) as $subject_id) :

					ClasseSubject::create([
						'classe_id' => $classe_id,
						'department_id' => $department_id,
						'subject_id' => $subject_id
					]);

				endforeach;

			endforeach;

		endforeach;

	}

}

?>