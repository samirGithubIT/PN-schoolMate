<?php

class Libmember extends Eloquent {

	protected $connection = 'school';
	protected $table = 'libmembers';
	protected $fillable = ['libraryuser_id', 'full_name', 'date_of_birth', 'contact_no', 'gender', 'photo', 'permanent_address', 'mailing_address'];

	// Create Library Member Rules and Validation
	public static $rules = ['libraryuser_id'	=> 'required|integer',
							'full_name'			=> 'required|min:3',
							'date_of_birth'		=> 'required|date',
							'contact_no'		=> 'required|min:11|unique:libmembers',
							'gender'			=> 'required|in:1,2']; // 1 = male, 2 = female

	public static function validate($data) {
		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);
	}	

	// Update Library Member Rules and Validation				
	public static function updateValidate($data) {
		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		$id = $data['id'];
		$rules = ["libraryuser_id"	=> "required|integer",
			      "full_name"		=> "required|min:3",
				  	"date_of_birth"	=> "required|date",
				  	"contact_no"		=> "required|min:11|unique:libmembers,contact_no,$id",
				  	"gender"			=> "required|in:1,2"]; // 1 = male, 2 = female		

		return Validator::make($data, $rules);
	}

	// Eloquent Relationship
	public function libraryuser() {
		return $this->belongsTo('LibraryUser');
	}

	public function libcirculations() {
		$this->hasMany('Libcirculation');
	}

}