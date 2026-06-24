<?php

class ConfigMeritsTableSeeder extends Seeder {

	public function run() {

		foreach(range(1,5) as $classe_id) :

			if($classe_id == 1 || $classe_id == 4) :

				$start = 1;
				$finish = 1;

				if($classe_id > 3) :
					$start = 2;
					$finish = 2;
				endif;	

				foreach(range($start,$finish) as $department_id) :

					foreach(range(1,1) as $section_id) :

						$initial = 1;
						$final = 1;

						foreach(range($initial,$final) as $exam_id) :

							ConfigMerit::create([
								'academic_year'		=> 2016,
								'classe_id'			=> $classe_id,
								'department_id'		=> $department_id,
								'section_id'		=> $section_id,
								'exam_id'			=> $exam_id,
							]);

						endforeach;

					endforeach;	

				endforeach;	

			endif;

		endforeach;	

	}

}