<?php

class MessageTableSeeder extends Seeder {

	public function run() {

		$initial_mobile_no = 1558131064;

		foreach(range(1,50) as $index) :

			$initial_mobile_no++;

			Message::create([
				'configmessage_id'	=> 1,
				'receiver_id'		=> $index,
				'mobile_no'			=> '0' . $initial_mobile_no,
				'status'			=> rand(0,1)
			]);

		endforeach;	

	}

}