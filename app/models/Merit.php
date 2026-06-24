<?php

class Merit extends Eloquent {



	protected $connection = 'school';
	protected $table = 'merits';
	public $timestamps = false;
	protected $fillable = ['configmerit_id', 'academicinfo_id', 'total_mark', 'gpa', 'pass'];



	//Create Merit Rules & Validation
	public static $rules = ['configmerit_id'	=> 'required|integer|exists:config_merits,id',
							'academicinfo_id'	=> 'required|integer|exists:academic_infos,id',
							'total_mark'		=> 'required|numeric',
							'gpa'				=> 'required|numeric',
							'pass'				=> 'required|boolean'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}	



	//Eloquent Relationship
	public function configmerit() {
		return $this->belongsTo('ConfigMerit');
	}

	public function academicinfo() {
		return $this->belongsTo('AcademicInfo');
	}



}