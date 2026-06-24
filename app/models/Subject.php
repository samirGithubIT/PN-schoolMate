<?php

class Subject extends Eloquent {



	protected $connection = 'school';
	protected $table = 'subjects';
	public $timestamps = false;
	protected $fillable = ['name', 'optional'];



	//Create Subject Rules & Validation
	public static $rules = ['name' => 'required|unique:subjects',
							'short_name' => 'required|unique:subjects',
							'optional' => 'required|boolean',
							'parent_subject' => 'required|integer'];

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

		$rules = ["name" => "required|unique:subjects,name,$id",
				  "short_name" => "required|unique:subjects,short_name,$id",
				  "optional" => "required|boolean",
				  "parent_subject" => "required|integer"];

		return Validator::make($data, $rules);

	}



	//Eloquent Relationship
	public function classesubjects() {
		return $this->hasMany('ClasseSubject');
	}	

	public function configexamparticles() {
		return $this->hasMany('ConfigExamParticle');
	}	

	public function configmarks() {
		return $this->hasMany('ConfigMark');
	}		

	public function fourthsubjects() {
		return $this->hasMany('FourthSubject');
	}	

	public function papersubject() {
		return $this->hasOne('PaperSubject');
	}	



}