<?php

class Message extends Eloquent {



	protected $connection = 'school';
	protected $table = 'messages';
	protected $fillable = ['configmessage_id', 'receiver_id', 'mobile_no', 'status'];



	//Create Message Rules & Validation
	public static $rules = ['configmessage_id'	=> 'required|integer',
							'receiver_id'		=> 'required|integer',
							'mobile_no'			=> 'required',
							'status'			=> 'required|boolean'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}		



	//Eloquent Relationship
	public function configmessage() {
		return $this->belongsTo('ConfigMessage');
	}				



}