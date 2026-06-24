<?php

class Section extends Eloquent {



	protected $connection = 'school';
	protected $table = 'sections';
	public $timestamps = false;
	protected $fillable = ['name', 'section_no'];



	//Create Section Rules & Validation
	public static $rules = ['name' => 'required|unique:sections'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}



	//Update Section Rules & Validation
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$id = $data['id'];

		$rules = ["name" => "required|unique:sections,name,$id"];

		return Validator::make($data, $rules);

	}



	//Eloquent Relationship
	public function classesections() {
		return $this->hasMany('ClasseSection');
	}	

	public function academicinfos() {
		return $this->hasMany('AcedemicInfo');
	}		

	public function configmarks() {
		return $this->hasMany('ConfigMark');
	}	

	public function configmerits() {
		return $this->hasMany('ConfigMerit');
	}		



}

?>