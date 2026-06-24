<?php

class Photo extends Eloquent {



	protected $connection = 'school';
	protected $table = 'photos';
	public $timestamps = false;
	protected $fillable = ['student_id', 'photo'];



	//Create Photo Rules & Validation
	public static $rules = ['student_id'=> 'required|integer|exists:students,id',
							'photo'		=> 'required|image|mimes:jpeg,jpg,png|max:50'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}		



	//Upload Photo Rules & Validation
	public static $upload_rules = ['academicinfo_id'	=> 'required|integer|exists:academic_infos,id',
								   'photo'				=> 'required|image|mimes:jpeg,jpg,png|max:250'];

	public static function uploadValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$upload_rules);

	}		



	//Eloquent Relationship				
	public function student() {
		return $this->belongsTo('Student');
	}	



}