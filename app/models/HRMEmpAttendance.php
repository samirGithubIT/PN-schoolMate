<?php

class HRMEmpAttendance extends Eloquent {

	protected $connection = 'school';
	protected $table = 'hrm_emp_attendances';
	public $timestamps = false;
	protected $fillable = ['date'];

	//Create Department Rules & Validation
	public static $rules = ['date' => 'required|date'];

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

		$rules = ["name" => "required|unique:hrm_departments,name,$id"];

		return Validator::make($data, $rules);
		
	}

}

?>