<?php

class HRMLeaveType extends Eloquent {

	protected $connection = 'school';
	protected $table = 'hrm_leave_types';
	public $timestamps = false;
	protected $fillable = ['name', 'days'];

	//Create Department Rules & Validation
	public static $rules = ['name' => 'required|unique:hrm_leave_types',
							'days' => 'required'];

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

		$rules = ["name" => "required|unique:hrm_leave_types,name,$id"];

		return Validator::make($data, $rules);
		
	}

}

?>