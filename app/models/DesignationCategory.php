<?php

class DesignationCategory extends Eloquent {



	protected $connection = 'school';
	protected $table = 'designation_categories';
	public $timestamps = false;
	protected $fillable = ['name'];



	//Create Designation Category Rules And Validation
	public static $rules = ['name' => 'required|unique:designation_categories'];

	public static function validate($data) {

		return Validator::make($data, self::$rules);

	}



	//Update Designation Category 
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$id = $data['id'];

		$rules = ['name' => 'required|unique:designation_categories,name,$id'];

		return Validator::make($data, $rules);

	}



	//Eloquent Relationship
	public function designations() {
		return $this->hasMany('Designation');		
	}



}