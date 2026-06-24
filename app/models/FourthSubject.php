<?php

class FourthSubject extends Eloquent {



	protected $connection = 'school';
	protected $table = 'fourth_subjects';
	public $timestamps = false;
	protected $fillable = ['academicinfo_id', 'subject_id'];



	//Create Fourth Subject Rules & Validation
	public static $rules = ['academicinfo_id'	=> 'required|integer',
							'subject_id'		=> 'required|integer'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}	



	//ELoquent Relationship
	public function academicinfo() {
		return $this->belongsTo('AcademicInfo');
	}

	public function subject() {
		return $this->belongsTo('Subject');
	}



}