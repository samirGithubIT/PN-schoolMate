<?php

class HRMEmployeeExperience extends Eloquent {

	protected $connection = 'school';
	protected $table = 'hrm_employee_experiences';
	public $timestamps = false;
	protected $fillable = ['employee_id', 'company_name', 'designation', 'duration', 'responsibility', 'order'];

	//Create Department Rules & Validation
	public static $rules = ['company_name' => 'required',
							'designation' => 'required',
							'duration' => 'required',
							'responsibility' => 'required',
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

		$rules = ["company_name" => "required"];

		return Validator::make($data, $rules);
		
	}

}

?>