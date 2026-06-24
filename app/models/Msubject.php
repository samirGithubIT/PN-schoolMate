<?php

class Msubject extends Eloquent {

	protected $connection = 'school';
	protected $table = 'msubjects';
	protected $fillable = ['material_id', 'subject_id'];

	// Create Msubject Rules & Validation
	public static $rules = ['material_id'	=> 'required|integer',
							'subject_id'	=> 'required|integer'];

	public static function validate($data) {
		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);
	}

	// Eloquent Relationship
	public function material() {

		return $this->belongsTo('Material');
	}

	public function subject() {

		return $this->belongsTo('Subject');
	}

}