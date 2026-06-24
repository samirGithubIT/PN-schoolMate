<?php

class ParentSubject extends Eloquent {



	protected $connection = 'school';
	protected $table = 'parent_subjects';
	public $timestamps = false;
	protected $fillable = ['name', 'short_name'];



	//Create Subject Rules & Validation
	public static $rules = ['name' 			=> 'required|unique:parent_subjects',
							'short_name'	=> 'required|unique:parent_subjects'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}



	//Update Subject Rules & Validation
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$id = $data['id'];

		$rules = ["name"		=> "required|unique:parent_subjects,name,$id",
				  "short_name"	=> "required|unique:parent_subjects,short_name,$id"];

		return Validator::make($data, $rules);

	}



	//Eloquent Relationship
	public function papersubjects() {
		return $this->hasMany('PaperSubject');
	}



}