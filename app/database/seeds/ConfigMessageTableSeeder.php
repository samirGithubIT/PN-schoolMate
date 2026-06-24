<?php

class ConfigMessageTableSeeder extends Seeder {

	public function run() {

		$sms_content = ['Dear Parents, Aponar sontan k 14 April,2016 sokal 7 tai Bangla nobo borsho boron upolokkhe school a pathaben. Sedin school 9 tai chuti hobe. From Head of RMSC',
						'Dear Employee, Agami 11/04/2016 (Monday at 3 PM) R.M.S.C School Hall Room a mot-binimoy shovate aponak uposthit hoyar jonno onurodh kora holo. From, Head of RMSC',
						'Dear Parents, Aponar obogotir jonno janachchi j 70% uposthiti chara kono student k Pre-Test Exam dite dewa hobe na. From Head of RMSC',
						'Dear Parents, Agami 11/04/2016 (Monday at 3 PM) class 10 ar Test result deya hobe',
						'Governing Body Members, Agami 11/04/2016 (Monday at 3 PM) meeting present thakar ahoban kora holo'];

		foreach(range(1,5) as $index) :

			ConfigMessage::create([
				'type'			=> $index,
				'sms_content'	=> $sms_content[$index-1],
				'sms_count'		=> Esm::getMessageCount($sms_content[$index-1])
			]);

		endforeach;

	}

}