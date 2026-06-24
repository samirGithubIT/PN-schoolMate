<?php

class PhonebookCategory extends Eloquent {



	protected $connection = 'school';
	protected $table = 'phonebook_categories';
	public $timestamps = false;
	protected $fillable = ['name'];



	//Create PhonebookCategory Rules & Validation
	public static $rules = ['name' => 'required|unique:phonebook_categories'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}



	//Update PhonebookCategory Rules & Validation
	public static function updateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$id = $data['id'];

		$rules = ["name" => "required|unique:phonebook_categories,name,$id"];

		return Validator::make($data, $rules);

	}



	//Eloquent Relationship
	public function phonebooks() {
		return $this->hasMany('Phonebook');
	}



}