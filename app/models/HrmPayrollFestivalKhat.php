<?php

class HrmPayrollFestivalKhat extends Eloquent {

	protected $connection = 'school';
	protected $table = 'hrm_payroll_festival_khats';
	public $timestamps = false;
	protected $fillable = ['khat_name', 'type'];

	//Create Department Rules & Validation
	// public static $rules = ['employee_id' => 'required',
	// 						'leave_type' => 'required'];

	// public static function validate($data) {

	// 	$verifier = App::make('validation.presence');
    // 	$verifier->setConnection('school');

    // 	return Validator::make($data, self::$rules);

	// }



	// //Update Department Rules & Validation
	// public static function updateValidate($data) {

	// 	$verifier = App::make('validation.presence');
    // 	$verifier->setConnection('school');		

	// 	$id = $data['id'];

	// 	$rules = ["employee_id" => "required"];

	// 	return Validator::make($data, $rules);
		
	// }
}

?>