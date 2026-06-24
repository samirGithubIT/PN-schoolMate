<?php

class Shift extends Eloquent {



	protected $connection = 'school';
	protected $table = 'shifts';
	public $timestamps = false;
	protected $fillable = ['name'];



	//Create shift Rules & Validation
	public static $rules = ['name' => 'required|unique:shifts'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}



	//Update shift Rules & Validation
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$id = $data['id'];

		$rules = ["name" => "required|unique:shifts,name,$id"];

		return Validator::make($data, $rules);

	}



	//ELoquent Relationship
	public function classeshifts() {
		return $this->hasMany('ClasseShift');
	}		

	public function academicinfos() {
		return $this->hasMany('AcedemicInfo');
	}	



}

?>