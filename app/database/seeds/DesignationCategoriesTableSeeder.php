<?php

class DesignationCategoriesTableSeeder extends Seeder {

	public function run() {

		$designation_categories = ['Admin', 'Staff', 'Principal', 'Teacher'];

		foreach($designation_categories as $designation_category) :

			DesignationCategory::create([
				'name' => $designation_category
			]);

		endforeach;

	}

}