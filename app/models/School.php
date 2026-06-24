<?php

class School extends Eloquent {



	protected $table = 'schools';
	public $timestamps = false;
	protected $fillable = ['name', 'phone', 'logo', 'highest_post', 'signature','address', 'website', 'database', 'studentpanel', 'studentpanel_password', 'sms_username', 'sms_password'];



	//Create School Rules & Validation
	public static $rules = ['name'					=> 'required|unique:schools',
							'phone'					=> 'required|unique:schools',
							'logo'					=> 'required|image|max:150',
							'highest_post'			=> 'required',
							'signature'				=> 'image|max:150',
							'address'				=> 'required',
							'website'				=> 'required',
							'database'				=> 'required|unique:schools',
							'studentpanel_password'	=> 'required',
							'sms_username'			=> 'unique:schools',
							'sms_password'			=> 'min:1'];

	public static function validate($data) {

		return Validator::make($data, self::$rules);

	}	



	//Update School Rules & Validation
	public static function updateValidate($data) {

		$id = $data['id'];

		$rules = ["name"					=> "required|unique:schools,name,$id",
				  "phone" 					=> "required|unique:schools,phone,$id",
				  "logo"					=> "image|max:150",
				  "highest_post"			=> "required",
				  "signature"				=> "image|max:150",	
				  "address"					=> "required",	
				  "website"					=> "required",				  	  
				  "database"				=> "required|unique:schools,database,$id",
				  "studentpanel_password"	=> "required",
				  "sms_username"			=> "unique:schools",
				  "sms_password"			=> "min:1"];

		return Validator::make($data, $rules);		  

	}	



	//School Login Rules & Validation
	public static $login_rules = ['id' => 'required|integer|exists:schools,id', 'password' => 'required'];

	public static function loginValidate($data) {

		return Validator::make($data, self::$login_rules);

	}



	//Eloquent Relationship	
	public function users() {
		return $this->hasMany('User');
	}		



}