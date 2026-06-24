<?php

class PayslipBill extends Eloquent {

	protected $connection = 'school';
	protected $table = 'payslip_bills';
	public $timestamps = false;
	protected $fillable = ['academic_year', 'payslip_titles_id', 'payslip_name', 'classe_id', 'department_id', 'section_id', 'shift_id', 'subject_id', 'total_amount', 'start_date', 'close_date', 'student_id', 'status', 'scl_code', 'fee_type', 'from_month', 'to_month', 'late_fees', 'payment_date'];


	// Create Payslip Rules & Validation
	public static $rules = ['academic_year'	=> 'required|integer',
													'payslip_titles_id'		=> 'required|integer',
													'payslip_name'	=> 'required',
													'classe_id'			=> 'required|integer',
													'department_id'	=> 'required|integer',
													'section_id'		=> 'required|integer',
													'shift_id'			=> 'required|integer',
													'subject_id'		=> 'required|integer',
													'total_amount'	=> 'required|integer',
													'start_date'		=> 'required|date',
													'close_date'		=> 'required|date',
													'student_id'		=> 'required|integer',
													'status'				=> 'required',
													'scl_code'				=> 'required',
													'fee_type'				=> 'required|integer',
													'from_month'				=> 'required|integer',
													'to_month'				=> 'required|integer',
													'payment_date'	=> 'required|date'];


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
	public function paysliptitle() {
		return $this->belongsTo('PayslipTitle', 'payslip_titles_id');		
	}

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

	public function student() {
		return $this->belongsTo('Student');
	}

}