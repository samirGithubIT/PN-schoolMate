<?php

class ClasseExamTableSeeder extends Seeder {

	public function run() {

		foreach(range(1,5) as $classe_id) :

			$initial = 1;
			$final = 2;

			if($classe_id == 5) :
				$initial = 3;
				$final = 4;
			endif;	

			foreach(range($initial,$final) as $exam_id) :

				ClasseExam::create([
					'classe_id'	=> $classe_id,
					'exam_id'	=> $exam_id
				]);

			endforeach;

		endforeach;

	}

}

?>