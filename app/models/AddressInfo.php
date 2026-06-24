<?php

class AddressInfo extends Eloquent {
	


	protected $connection = 'school';
	protected $table = 'address_infos';
	public $timestamps = false;
	protected $fillable = ['student_id', 'village', 'post_office', 'postal_code', 'thana', 'district', 'division', 'country'];



	//Create Address Info Rules & Validation
	public static $rules = ['student_id'	=> 'required|integer|exists:students,id',
							'village'		=> 'required',
							'post_office'	=> 'required',
							'postal_code'	=> 'required',
							'thana'			=> 'required',
							'district'		=> 'required',
							'division'		=> 'required',
							'country'		=> 'required'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules); 

	}



	//Eloquent Relationship
	public function student() {
		return $this->belongsTo('Student');
	}



}