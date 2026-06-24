<?php

class PassPercentageValue extends Eloquent {



	protected $connection = 'school';
	protected $table = 'pass_percentage_values';
	public $timestamps = false;
	protected $fillable = ['classe_id', 'name', 'percentage_pass_val'];



	//Create PassPercentageValue Rules & Validation
	public static $rules = ['classe_id'				=> 'required|integer|exists:classes,id|unique:pass_percentage_values',
							'name'					=> 'required',
							'percentage_pass_val'	=> 'required|integer'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules); 

	}



	//Update PassPercentageValue Rules & Validation
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$id = $data['id'];		

		$rules = ["classe_id"			=> "required|integer|exists:classes,id|unique:pass_percentage_values,classe_id,$id",
				  "name"				=> "required",
				  "percentage_pass_val"	=> "required|integer"];	

		return Validator::make($data, $rules);

	}



	//Eloquent Relationship
	public function classe() {
		return $this->belongsTo('Classe');
	}



}