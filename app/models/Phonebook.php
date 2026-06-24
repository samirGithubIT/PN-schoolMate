<?php

class Phonebook extends Eloquent {



	protected $connection = 'school';
	protected $table = 'phonebooks';
	public $timestamps = false;
	protected $fillable = ['phonebookcategory_id', 'contact_name', 'mobile_no'];



	//Create Phonebook Rules & Validation
	public static $rules = ['phonebookcategory_id'	=> 'required|integer|exists:phonebook_categories,id',
							'contact_name'			=> 'required',
							'mobile_no'				=> 'required|unique:phonebooks'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}	



	//Update Phonebook Rules & Validation
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$id = $data['id'];

		$rules = ["phonebookcategory_id"	=> "required|integer|exists:phonebook_categories,id",
				  "contact_name"			=> "required",
				  "mobile_no"				=> "required|unique:phonebooks,mobile_no,$id"];

		return Validator::make($data, $rules);		  

	}



	//Eloquent Relationship
	public function phonebookcategory() {
		return $this->belongsTo('PhonebookCategory');
	}					



}