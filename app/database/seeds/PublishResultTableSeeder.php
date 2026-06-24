<?php

class PublishResultTableSeeder extends Seeder {

	public function run() {

		foreach(range(1,5) as $index) :

			if($index == 1 || $index == 4) :

				foreach(range(0,2) as $exam_id) :

					PublishResult::create([
						'academic_year'		=> 2016,
						'classe_id'			=> $index,
						'exam_id'			=> $exam_id,
						'publish_date'		=> date('Y-m-d'),
						'close_date'		=> date('Y-m-d', strtotime("+5 days"))
					]);

				endforeach;

			endif;

		endforeach;

	}

}

?>