<?php

class UserSubjectPermission extends Eloquent {
	


	protected $connection = 'school';
	protected $table = 'user_subject_permissions';
	public $timestamps = false;
	protected $fillable = ['user_id', 'classe_id', 'section_id', 'department_id', 'subject_id'];



	//Create Address Info Rules & Validation
	public static $rules = [
		'user_id'           => 'required|integer|exists:users,id',
		'classe_id.*'       => 'required|integer',
		'department_id.*'   => 'required|integer',
		'section_id.*'      => 'required|integer',
		'subject_id.*'      => 'required|integer',
	];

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
	public function user() {
		return $this->belongsTo('User');
	}
	public function subject() {
		return $this->belongsTo('Subject');
	}



}