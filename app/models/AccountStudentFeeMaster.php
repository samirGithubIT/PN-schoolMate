<?php

class AccountStudentFeeMaster extends Eloquent {

	protected $connection = 'school';
	protected $table = 'account_student_fee_master';
	public $timestamps = false;
	protected $fillable = ['payslip_id','amount','date'];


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
	public function className() {
		return $this->belongsTo('Classe','classe_id');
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
	public function studentName() {
		return $this->belongsTo('Student','student_id');
	}
	public function deptName() {
		return $this->belongsTo(Department::class,'department');
	}




	//Eloquent Relationship


}