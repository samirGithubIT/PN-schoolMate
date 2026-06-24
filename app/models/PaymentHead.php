<?php

class PaymentHead extends Eloquent {

	protected $connection = 'school';
	protected $table = 'payment_heads';
	public $timestamps = false;
	protected $fillable = ['payment_head_title', 'payment_description'];


	// Create Payment Rules & Validation
	public static $rules = ['payment_head_title' => 'required|unique:payment_heads',
												'payment_description' => 'required'];


	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}


	// Update Payment Rules & Validation
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$id = $data['id'];

		$rules = ["payment_head_title" => "required|unique:payment_heads,payment_head_title,$id",
					  "payment_description" => "required"];

		return Validator::make($data, $rules);

	}


	//Eloquent Relationship
	// public function classesubjects() {
	// 	return $this->hasMany('ClasseSubject');
	// }	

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