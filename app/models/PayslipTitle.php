<?php

class PayslipTitle extends Eloquent {

	protected $connection = 'school';
	protected $table = 'payslip_titles';
	public $timestamps = false;
	protected $fillable = ['payslip_name', 'academic_year', 'classe_id', 'department_id', 'section_id', 'shift_id', 'payment_types_id', 'subject_id', 'fee_type', 'from_month', 'total_amount', 'start_date', 'close_date'];


	// Create Payslip Rules & Validation
	public static $rules = ['academic_year'	=> 'required|integer',
													'classe_id'		=> 'required|integer',
													'department_id'	=> 'required|integer',
													'section_id'	=> 'required|integer',
													'shift_id'		=> 'required|integer',
													'payment_types_id'		=> 'required|integer',
													'subject_id'	=> 'required|integer',
													'fee_type'	=> 'required|integer',
													'total_amount'	=> 'required|integer',
													'payslip_name'		=> 'required',
													'from_month'		=> 'required|integer',
													'start_date'		=> 'required|date',
													'close_date'		=> 'required|date'];


	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}


	// Update Payment Rules & Validation
	// public static function updateValidate($data) {

	// 	$verifier = App::make('validation.presence');
	// 	$verifier->setConnection('school');

	// 	$id = $data['id'];

	// 	$rules = ["title" => "required|unique:payment_types,title,$id",
	// 				  "description" => "required"];

	// 	return Validator::make($data, $rules);

	// }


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

	public function paymenttype() {
		return $this->belongsTo('PaymentType', 'payment_types_id');
	}

	public function subject() {
		return $this->belongsTo('Subject');
	}

}