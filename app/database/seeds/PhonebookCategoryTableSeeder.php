<?php

class PhonebookCategoryTableSeeder extends Seeder {

	public function run() {

		$category = ['Governing Body', 'Committee members'];

		foreach(range(0,1) as $index) :

			PhonebookCategory::create([
				'name' => $category[$index]
			]);

		endforeach;

	}

}