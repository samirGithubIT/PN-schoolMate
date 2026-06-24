<?php

class Student extends Eloquent {



	protected $connection = 'school';
	protected $table = 'students';
	public $timestamps = false;
	protected $fillable = ['name', 'gender', 'date_of_birth', 'religion', 'mobile', 'email', 'status'];



	//Create Student Rules & Validation
	public static $rules = ['name'			=> 'required',
						  	'gender'		=> 'required|integer|in:1,2',
						  	'date_of_birth'	=> 'required|date',
						  	'religion'		=> 'required',
						  	'mobile'		=> 'required|unique:students',
						  	'email'			=> 'required|unique:students',
						  	'status'		=> 'boolean'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}	



	//Update Student Rules & Validation
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$id = $data['id'];

		$rules = ["name"			=> "required",
				  "gender"			=> "required|integer|in:1,2",
				  "date_of_birth"	=> "required|date",
				  "religion"		=> "required",
				  "mobile"			=> "required|unique:students,mobile,$id",
				  "email"			=> "required|unique:students,email,$id",
				  "status"			=> "boolean"];

		return Validator::make($data, $rules);

	}



	//Student Insert Rules & Validation
	public static function studentValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$student_rules = ['classe_id'			=> 'required|integer|exists:classes,id',
						  'department_id'		=> 'required|integer|exists:departments,id',
						  'section_id'			=> 'required|integer|exists:sections,id',
						  'shift_id'			=> 'required|integer|exists:shifts,id',
						  'academic_year'		=> 'required|integer',
						  'roll'				=> 'required|integer',
						  'name'				=> 'required'];				

		return Validator::make($data, $student_rules);

	}		



	//Student Update Rules & Validation
	public static function studentUpdateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');
		
		$student_rules = ['classe_id'			=> 'required|integer|exists:classes,id',
						  'department_id'		=> 'required|integer|exists:departments,id',
						  'section_id'			=> 'required|integer|exists:sections,id',
						  'shift_id'			=> 'required|integer|exists:shifts,id',
						  'academic_year'		=> 'required|integer',
						  'roll'				=> 'required|integer',
						  'name'				=> 'required'];			

		return Validator::make($data, $student_rules);

	}					  			



	//Eloquent Relationship
	public function academicinfos() {
		return $this->hasMany('AcedemicInfo');
	}

	public function guardian() {
		return $this->hasOne('Guardian');
	}

	public function addressinfo() {
		return $this->hasOne('AddressInfo');
	}

	public function medicalinfo() {
		return $this->hasOne('MedicalInfo');
	}

	public function photo() {
		return $this->hasOne('Photo');
	}



}