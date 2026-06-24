<?php

class ClassesTableSeeder extends Seeder {

	public function run() {

		$classes = ['Six', 'Seven', 'Eight', 'Nine', 'Ten'];

		$has_optional_subject = 0;
		$meritlist = 1;

		foreach(range(0,4) as $index) :

			if($index > 2) :
				$has_optional_subject = 1;
				$meritlist = 2;
			endif;	

			Classe::create([
				'name'					=> $classes[$index],
				'has_optional_subject'	=> $has_optional_subject,
				'meritlist'				=> $meritlist
			]);

		endforeach;

	}

}

?>