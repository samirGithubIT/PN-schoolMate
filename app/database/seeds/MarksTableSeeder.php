<?php

class MarksTableSeeder extends Seeder {

	public function run() {

		foreach(range(1,40) as $academicinfo_id) :

			if(($academicinfo_id >= 1 && $academicinfo_id <= 10) || ($academicinfo_id >= 31 && $academicinfo_id <= 40)) :
			
				if($academicinfo_id >= 1 && $academicinfo_id <= 10) :
					$low = 1;
					$high = 6;
				endif;	

				if($academicinfo_id >= 31 && $academicinfo_id <= 40) :
					$low = 7;
					$high = 30;
				endif;			

				foreach(range($low,$high) as $configmark_id) :

					$limit = 3;

					if($configmark_id > 11) :
						$limit = 4;
					endif;	

					if($configmark_id >= 19 && $configmark_id <= 23) :
						$limit = 3;
					endif;						

					foreach(range(1,$limit) as $xmparticle_id) :

						if($xmparticle_id == 1) :
							$initial = 7;
							$final = 10;
						endif;	

						if($xmparticle_id == 2) :
							$initial = 17;
							$final = 50;
						endif;

						if($xmparticle_id == 3) :
							$initial = 10;
							$final = 30;
						endif;

						if($xmparticle_id == 4) :
							$initial = 5;
							$final = 10;
						endif;														

						Mark::create([
							'academicinfo_id'	=> $academicinfo_id,
							'configmark_id'		=> $configmark_id,
							'xmparticle_id'		=> $xmparticle_id,
							'mark'				=> rand($initial, $final)
						]);

					endforeach;	

				endforeach;	

			endif;	

		endforeach;

	}

}