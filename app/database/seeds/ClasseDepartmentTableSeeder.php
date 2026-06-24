<?php

class ClasseDepartmentTableSeeder extends Seeder {

	public function run() {

		foreach(range(1,5) as $classe_id) :

			$initial = 1;
			$final = 1;

			if($classe_id > 3) :
				$initial = 2;
				$final = 4;
			endif;	

			foreach(range($initial,$final) as $department_id) :

				ClasseDepartment::create([
					'classe_id'		=> $classe_id,
					'department_id'	=> $department_id
				]);
			
			endforeach;

		endforeach;	

	}

}

?>