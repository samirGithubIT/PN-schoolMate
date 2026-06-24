<?php

class HRMSalary extends Eloquent {

	protected $connection = 'school';
	protected $table = 'hrm_salary';
	public $timestamps = false;
	protected $fillable = ['month', 'year', 'date', 'employee_id', 'salary'];

	//Create Department Rules & Validation
	public static $rules = ['month' => 'required',
							'year' => 'required',
							'date' => 'required'];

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

		$rules = ["month" => "required"];

		return Validator::make($data, $rules);
		
	}

}

?>