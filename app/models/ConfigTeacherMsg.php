<?php

class ConfigTeacherMsg extends Eloquent {

	protected $connection = 'school';
	protected $table = 'config_teachermsg';
	protected $fillable = ['type', 'sms_content', 'sms_count'];

	// Create ConfigTeacherMsg Rules & Validation
	public static $rules = ['type'	=> 'required|integer',
													'sms_content'	=> 'required',
													'sms_count'	=> 'required|integer'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}

	// Send Message Rules & Validation
	public static $send_sms_rules = ['message' => 'required'];

	public static function sendSmsValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$send_sms_rules);
	}

	// Eloquent Relationship
	public function messages() {
		return $this->hasMany('TeachersMessage');
	}

}