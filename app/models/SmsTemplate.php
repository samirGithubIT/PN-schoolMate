<?php

class SmsTemplate extends Eloquent {



	protected $connection = 'school';
	protected $table = 'sms_templates';
	public $timestamps = false;
	protected $fillable = ['title', 'content'];



	//Create SmsTemplate Rules & Validation
	public static $rules = ['title'		=> 'required|unique:sms_templates',
							'content'	=> 'required'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}			



	//Update SmsTemplate Rules & Validation
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$id = $data['id'];

		$rules = ["title"	=> "required|unique:sms_templates,title,$id",
				  "content" => "required"];

		return Validator::make($data, $rules);		  

	}			



}