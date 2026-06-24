<?php

class Unit extends Eloquent {

	protected $connection = 'school';
	protected $table = 'units';
	public $timestamps = false;
	protected $fillable = ['name'];


	// Create Class Rules & Validation
	public static $rules = ['name'	=> 'required|unique:units'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);
	}		


	// Update Class Rules & Validation
	public static function updateValidate($data ,$id) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$rules = ["name"		=> "required|unique:units,name,$id"];

		return Validator::make($data, $rules);

	}

}