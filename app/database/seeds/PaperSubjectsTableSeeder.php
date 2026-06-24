<?php

class PaperSubjectsTableSeeder extends Seeder {

	public function run() {

		foreach(range(1,2) as $parentsubject_id) :

			$initial = 1;
			$final = 2;

			if($parentsubject_id == 2) :
				$initial = 3;
				$final = 4;
			endif;	

			foreach(range($initial, $final) as $subject_id) :

				PaperSubject::create([
					'parentsubject_id'	=> $parentsubject_id,
					'subject_id'		=> $subject_id
				]);

			endforeach;

		endforeach;

	}

}

?>