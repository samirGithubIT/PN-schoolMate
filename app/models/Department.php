<?php

class Department extends Eloquent {



	protected $connection = 'school';
	protected $table = 'departments';
	public $timestamps = false;
	protected $fillable = ['name'];



	//Create Department Rules & Validation
	public static $rules = ['name' => 'required|unique:departments'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
    	$verifier->setConnection('school');

    	return Validator::make($data, self::$rules);

	}



	//Update Department Rules & Validation
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
    	$verifier->setConnection('school');		

		$id = $data['id'];

		$rules = ["name" => "required|unique:departments,name,$id"];

		return Validator::make($data, $rules);
		
	}



	//Eloquent Relationship
	public function classedepartments() {
		return $this->hasMany('ClasseDepartment');
	}

	public function academicinfos() {
		return $this->hasMany('AcedemicInfo');
	}	

	public function classesections() {
		return $this->hasMany('ClasseSection');
	}

	public function classeshifts() {
		return $this->hasMany('ClasseShift');
	}

	public function classesubjects() {
		return $this->hasMany('ClasseSubject');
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



}

?>