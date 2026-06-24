<?php

class AccountStudentFee extends Eloquent {

	protected $connection = 'school';
	protected $table = 'account_student_fees';
	public $timestamps = false;
	protected $fillable = ['student_id','payslip_id','academic_year','amount','pending_amount','status','month','payment_at'];


	//Create Notice Rules & Validation
	// public static $rules = [
    //                         'name'	=> 'required',
    //                         'classe_id'	=> 'required',
    //                         'academic_year'	=> 'required'
						
	// 						];

	// public static function validate($data) {

	// 	$verifier = App::make('validation.presence');
	// 	$verifier->setConnection('school');

	// 	return Validator::make($data, self::$rules);

	// }

	public function payslipName() {
		return $this->belongsTo('AccountSector','account_sector_id');
	}
	public function studentName() {
		return $this->belongsTo('Student','student_id');
	}
	public function academicInfo() {
		return $this->belongsTo('AcademicInfo','student_id','student_id');
	}
	public function photo() {
		return $this->belongsTo('Photo','student_id','student_id');
	}

	public function payslip() {
		return $this->belongsTo('AccountPayslip','payslip_id');
	}
	public function monthName() {
		return $this->belongsTo('Month','month');
	}
	public function examName() {
		return $this->belongsTo('Exam','exam');
	}




	//Eloquent Relationship


}