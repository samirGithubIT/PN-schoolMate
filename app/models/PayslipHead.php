<?php

class PayslipHead extends Eloquent {

	protected $connection = 'school';
	protected $table = 'payslip_heads';
	public $timestamps = false;
	protected $fillable = ['payslip_title_id', 'payment_heads_id', 'head_amount'];


	// Create Payslip Head Rules & Validation
	public static $rules = ['payslip_title_id'	=> 'required|integer',
													'payment_heads_id'		=> 'required|integer',
													'head_amount'	=> 'required|integer'];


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

	// 	$rules = ["title" => "required|unique:payslip_heads,title,$id",
	// 				  "description" => "required"];

	// 	return Validator::make($data, $rules);

	// }


	//Eloquent Relationship
	public function paysliptitle() {
		return $this->belongsTo('PayslipTitle');
	}

	public function paymenthead() {
		return $this->belongsTo('PaymentHead');
	}	

	// public function configexamparticles() {
	// 	return $this->hasMany('ConfigExamParticle');
	// }	

	// public function configmarks() {
	// 	return $this->hasMany('ConfigMark');
	// }		

	// public function fourthsubjects() {
	// 	return $this->hasMany('FourthSubject');
	// }	

	// public function papersubject() {
	// 	return $this->hasOne('PaperSubject');
	// }	



}