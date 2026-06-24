<?php

class ConfigExamParticlesTableSeeder extends Seeder {

	public function run() {

		foreach(range(1,5) as $classe_id) :

			$initial = 1;
			$final = 1;

			if($classe_id > 3) :
				$initial = 2;
				$final = 4;
			endif;	
		
			foreach(range($initial,$final) as $department_id) :

				$start = 1;
				$end = 3;

				if($classe_id > 3) :
					$end = 12;
				endif;					

				foreach(range($start,$end) as $subject_id) :

					$first = 1;
					$last = 3;

					if($subject_id > 5) :
						$last = 4;
					endif;	

					foreach(range($first,$last) as $xmparticle_id) :

						$total = Xmparticle::whereId($xmparticle_id)->pluck('total');
						$pass = Xmparticle::whereId($xmparticle_id)->pluck('pass');

						if($subject_id < 6 && $xmparticle_id == 1) :
							$total = 20;
							$pass = 7;
						endif;

						ConfigExamParticle::create([
							'classe_id'		=> $classe_id,
							'department_id'	=> $department_id,
							'subject_id'	=> $subject_id,
							'xmparticle_id'	=> $xmparticle_id,
							'total'			=> $total,
							'pass'			=> $pass
						]);

					endforeach;

				endforeach;

			endforeach;

		endforeach;

	}

}