<?php

class HRMDesignation extends Eloquent {

	protected $connection = 'school';
	protected $table = 'hrm_designations';
	public $timestamps = false;
	protected $fillable = ['name', 'display_name'];

	//Create Department Rules & Validation
	public static $rules = ['name' => 'required|unique:hrm_designations',
							'display_name' => 'required'];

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

		$rules = ["name" => "required|unique:hrm_designations,name,$id"];

		return Validator::make($data, $rules);
		
	}

}

?>