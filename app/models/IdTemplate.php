<?php

class IdTemplate extends Eloquent {

	protected $connection = 'school';
	protected $table = 'id_templates';
	public $timestamps = false;
	protected $fillable = ['template_name', 'template_url', 'template_icon', 'rfid_front', 'rfid_back', 'status'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);
	}

}