<?php

class PayslipFee extends Eloquent {

	protected $connection = 'school';
	protected $table = 'payslip_fees';
	public $timestamps = false;
	protected $fillable = ['payslip_titles_id', 'payslip_name', 'academic_year', 'classe_id', 'department_id', 'section_id', 'shift_id', 'amount', 'pay_month', 'student_id', 'payment_date', 'scl_code'];


	// Create Payslip Rules & Validation
	public static $rules = ['payslip_titles_id' => 'required|integer',
													'payslip_name'		=> 'required',
													'academic_year'	=> 'required|integer',
													'classe_id'		=> 'required|integer',
													'department_id'	=> 'required|integer',
													'section_id'	=> 'required|integer',
													'shift_id'		=> 'required|integer',
													'amount'	=> 'required|integer',
													'pay_month'		=> 'required',
													'student_id'	=> 'required|integer',
													'payment_date'	=> 'required|date',
													'scl_code'		=> 'required'];


	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}


	//Eloquent Relationship
	public function classe() {
		return $this->belongsTo('Classe');		
	}

	public function department() {
		return $this->belongsTo('Department');
	}

	public function section() {
		return $this->belongsTo('Section');
	}

	public function shift() {
		return $this->belongsTo('Shift');
	}

	public function paysliptitle() {
		return $this->belongsTo('PayslipTitle', 'payslip_titles_id');
	}


}