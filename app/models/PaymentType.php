<?php

class PaymentType extends Eloquent {

	protected $connection = 'school';
	protected $table = 'payment_types';
	public $timestamps = false;
	protected $fillable = ['title', 'description'];


	// Create Payment Rules & Validation
	public static $rules = ['title' => 'required|unique:payment_types',
												'description' => 'required'];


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

		$rules = ["title" => "required|unique:payment_types,title,$id",
					  "description" => "required"];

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