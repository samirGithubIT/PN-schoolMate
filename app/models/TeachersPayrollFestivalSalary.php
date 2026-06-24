<?php

class TeachersPayrollFestivalSalary extends Eloquent {

	protected $connection = 'school';
	protected $table = 'teachers_payroll_festival_salaries';
	public $timestamps = false;
	protected $fillable = ['employee_id', 'hrm_payroll_festival_khat_id','amount','type','is_active'];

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