<?php

class Classe extends Eloquent {



	protected $connection = 'school';
	protected $table = 'classes';
	public $timestamps = false;
	protected $fillable = ['name', 'has_optional_subject', 'meritlist', 'class_no'];



	//Create Class Rules & Validation
	public static $rules = ['name'					=> 'required|unique:classes',
							'has_optional_subject'	=> 'required|boolean',
							'meritlist'				=> 'required|integer|in:1,2'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}		



	//Update Class Rules & Validation
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$id = $data['id'];

		$rules = ["name"					=> "required|unique:classes,name,$id",
				  "has_optional_subject"	=> "required|boolean",
				  "meritlist"				=> "required|integer|in:1,2"];

		return Validator::make($data, $rules);

	}



	//Eloquent Relationship
	public function classedepartments() {
		return $this->hasMany('ClasseDepartment');
	}	

	public function classesections() {
		return $this->hasMany('ClasseSection');
	}	

	public function classeshifts() {
		return $this->hasMany('ClasseShift');
	}

	public function academicinfos() {
		return $this->hasMany('AcedemicInfo');
	}		

	public function classesubjects() {
		return $this->hasMany('ClasseSubject');
	}	

	public function classeexams() {
		return $this->hasMany('ClasseExam');
	}	

	public function configexamparticles() {
		return $this->hasMany('ConfigExamParticle');
	}

	public function configmarks() {
		return $this->hasMany('ConfigMark');
	}

	public function configmerits() {
		return $this->hasMany('ConfigMerit');
	}	

	public function passpercentagevalue() {
		return $this->hasOne('PassPercentageValue');
	}

	public function publishresults() {
		return $this->hasMany('PublishResult');
	}



}