<?php

class Guardian extends Eloquent {



	protected $connection = 'school';
	protected $table = 'guardians';
	public $timestamps = false;
	protected $fillable = ['student_id', 'father_name', 'mother_name', 'guardian_name', 'father_occupation', 'mother_occupation', 'guardian_occupation', 'father_mobile', 'mother_mobile', 'guardian_mobile', 'guardian_email', 'guardian_income', 'relation'];



	//Create Guardian Rules & Validation
	public static $rules = ['student_id'			=> 'required|integer',
							'father_name'			=> 'required',
							'mother_name'			=> 'required',
							'guardian_name'			=> 'required',
							'father_occupation'		=> 'required',
							'mother_occupation'		=> 'required',
							'guardian_occupation'	=> 'required',
							'father_mobile'			=> 'required',
							'mother_mobile'			=> 'required',
							'guardian_mobile'		=> 'required',
							'guardian_email'		=> 'required',
							'guardian_income'		=> 'required',
							'relation'				=> 'required'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}	



	//Eloquent Relationship
	public function student() {
		return $this->belongsTo('Student');
	}					



}