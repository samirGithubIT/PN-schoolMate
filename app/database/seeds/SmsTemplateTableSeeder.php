<?php

class SmsTemplateTableSeeder extends Seeder {

	public function run() {

		$title = ['Boishakh', 'Guardian Meeting'];
		$content = ['Dear Parents, Aponar sontan k 14 April,2016 sokal 7 tai Bangla nobo borsho boron upolokkhe school a pathaben. Sedin school 9 tai chuti hobe. From Head of RMSC',
					'Dear Parents, Agami 11/04/2016 (Monday at 3 PM) R.M.S.C School Hall Room a mot-binimoy shovate aponak uposthit hoyar jonno onurodh kora holo. From, Head of RMSC'];

		foreach(range(0,1) as $index) :

			SmsTemplate::create([
				'title'		=> $title[$index],
				'content'	=> $content[$index]
			]);

		endforeach;	

	}

}