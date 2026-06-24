<?php

class SmsContent extends Eloquent {

	protected $connection = 'school';
	protected $table = 'sms_contents';
	public $timestamps = false;
	protected $fillable = ['content', 'type'];

	// Create SMS Contents Rules & Validation
	public static $rules = ['content' => 'required|unique:sms_contents'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
    $verifier->setConnection('school');

    return Validator::make($data, self::$rules);
	}

	// Update SMS Contents Rules & Validation
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
    $verifier->setConnection('school');		

		$id = $data['id'];
		$rules = ["content" => "required|unique:sms_contents,content,$id"];

		return Validator::make($data, $rules);
	}

}