<?php

class Circulation extends Eloquent {

	protected $connection = 'school';
	protected $table = 'circulations';
	protected $fillable = ['libraryuser_id', 'issued_days', 'overdue_amount', 'maximum_issue'];

	// Create Circulation Rules & Validation
	public static $rules = ['libraryuser_id'	=> 'integer',
							'issued_days'		=> 'required|integer|min:1',
							'overdue_amount'	=> 'required|numeric',
							'maximum_issue'		=> 'required|integer'];

	public static function validate($data) {
		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');
		
		return Validator::make($data, self::$rules);
	}

	// Eloquent Relationship
	public function libraryuser() {
		return $this->belongsTo('LibraryUser');
	}

}