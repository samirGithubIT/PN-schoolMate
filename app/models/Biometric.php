<?php

class Biometric extends Eloquent {

	protected $connection = 'school';
	protected $table = 'biometrics';
	public $timestamps = false;
	protected $fillable = ['student_id', 'biometrics_id', 'mobileno'];

	// Create Biometric Rules & Validation
	public static $rules = ['biometrics_id'	=> 'required|unique:biometrics',
											  	'mobileno'		=> 'required|unique:biometrics'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);
	}	

	// Update Biometric Rules & Validation
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$id = $data['id'];
		$rules = ["biometrics_id"			=> "required|unique:biometrics",
						  "mobileno"			=> "required|unique:biometrics,mobileno,$id"];

		return Validator::make($data, $rules);
	}

}