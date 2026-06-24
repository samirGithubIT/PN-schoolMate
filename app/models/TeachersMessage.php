<?php

class TeachersMessage extends Eloquent {

	protected $connection = 'school';
	protected $table = 'teachers_messages';
	protected $fillable = ['config_teachermsg_id', 'receiver_id', 'mobile_no', 'status'];

	// Create TeachersMessage Rules & Validation
	public static $rules = ['config_teachermsg_id'	=> 'required|integer',
							'receiver_id'		=> 'required|integer',
							'mobile_no'			=> 'required',
							'status'			=> 'required|boolean'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}		

	// Eloquent Relationship
	public function configmessage() {
		return $this->belongsTo('ConfigTeacherMsg');
	}

	public function category() {
		return $this->belongsTo('PhonebookCategory');
	}

}