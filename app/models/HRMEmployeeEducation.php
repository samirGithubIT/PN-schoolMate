<?php

class HRMEmployeeEducation extends Eloquent {

	protected $connection = 'school';
	protected $table = 'hrm_employee_educations';
	public $timestamps = false;
	protected $fillable = ['employee_id', 'degree', 'group', 'institute', 'result', 'pass_year', 'order'];

	//Create Department Rules & Validation
	public static $rules = ['degree' => 'required',
							'group' => 'required',
							'institute' => 'required',
							'pass_year' => 'required',
							'order' => 'required'];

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

		$rules = ["degree" => "required"];

		return Validator::make($data, $rules);
		
	}

}

?>