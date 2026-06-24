<?php

class LibraryUser extends Eloquent {

	protected $connection = 'school';
	protected $table = 'libraryusers';
	protected $fillable = ['user_type'];

	// Create Library User Rules & Validation
	public static $rules = ['user_type' => 'required|min:4|unique:libraryusers'];

	public static function validate($data) {
		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);
	}

	// Update Library User Rules & Validation
	public static function updateValidate($data) {
		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$id = $data['id'];
		$rules = ["user_type" => "required|min:4|unique:libraryusers,user_type,$id"];
		return Validator::make($data, $rules);
	}

	// Eloquent Relationship
	public function circulation() {
		return $this->hasOne('Circulation');
	}

	public function libmembers() {
		return $this->hasMany('Libmember');
	}

}