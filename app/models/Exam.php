<?php

class Exam extends Eloquent {

	protected $connection = 'school';
	protected $table = 'exams';
	public $timestamps = false;
	protected $fillable = ['name'];

	//Create Exam Rules & Validation
	public static $rules = ['name' => 'required|unique:exams'];

	public static function validate($data) {
		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}

	//Update Exam Rules & Validation
	public static function updateValidate($data) {
		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');
		$id = $data['id'];
		$rules = ["name" => "required|unique:exams,name,$id"];

		return Validator::make($data, $rules);
	}
	
	//Eloquent Relationship
	public function classeexams() {
		return $this->hasMany('ClasseExam');
	}	

	public function configmarks() {
		return $this->hasMany('ConfigMark');
	}	

	public function configmerits() {
		return $this->hasMany('ConfigMerit');
	}

	public function publishresults() {
		return $this->hasMany('PublishResult');
	}			



}