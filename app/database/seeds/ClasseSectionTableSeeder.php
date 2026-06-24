<?php

class ClasseSectionTableSeeder extends Seeder {

	public function run() {

		foreach(range(1,5) as $classe_id) :

			$first = 1;
			$last = 1;

			if($classe_id > 3) :
				$first = 2;
				$last = 4;
			endif;	

			foreach(range($first, $last) as $department_id) :

				$initial = 1;
				$final = 1;

				foreach(range($initial,$final) as $section_id) :

					ClasseSection::create([
						'classe_id'		=> $classe_id,
						'department_id'	=> $department_id,
						'section_id'	=> $section_id
					]);
				
				endforeach;

			endforeach;

		endforeach;	

	}

}

?>