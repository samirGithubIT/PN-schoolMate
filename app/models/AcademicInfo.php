<?php

class AcademicInfo extends Eloquent {



	protected $connection = 'school';
	protected $table = 'academic_infos';
	protected $fillable = ['student_id', 'classe_id', 'department_id', 'section_id', 'shift_id', 'academic_year', 'roll', 'status'];



	//Create Academic Info Rules & Validation
	public static $rules = ['student_id'	=> 'required|integer|exists:students,id',
							'classe_id'		=> 'required|integer',
							'department_id'	=> 'required|integer',
							'section_id'	=> 'required|integer',
							'shift_id'		=> 'required|integer',
							'academic_year'	=> 'required|integer',
							'roll'			=> 'required|integer',
							'status'		=> 'boolean'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}	



	//Fourth Subject Rules & Validation
	public static $section_pr_rules = ['academic_year'		=> 'required|integer',
									   'classe_id'			=> 'required|integer|exists:classes,id',
									   'department_id'		=> 'required|integer|exists:departments,id',
									   'section_id'			=> 'required|integer|exists:sections,id'];

	public static function sectionPerValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$section_pr_rules);

	}								   



	//Insert CSV Rules & Validation
	public static $csv_rules = ['academic_year'		=> 'required|integer',
								'classe_id'			=> 'required|integer|exists:classes,id',
								'department_id'		=> 'required|integer|exists:departments,id',
								'section_id'		=> 'required|integer|exists:sections,id',
								'shift_id'			=> 'required|integer|exists:shifts,id',
								'csv_file'			=> 'required|mimes:csv,txt'];

	public static function csvValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$csv_rules);

	}	



	//Eloquent Relationship
	public function student() {
		return $this->belongsTo('Student');
	}

	public function classe() {
		return $this->belongsTo('Classe');
	}

	public function department() {
		return $this->belongsTo('Department');
	}

	public function section() {
		return $this->belongsTo('Section');
	}

	public function shift() {
		return $this->belongsTo('Shift');
	}

	public function marks() {
		return $this->hasMany('Mark');
	}

	public function fourthsubject() {
		return $this->hasOne('FourthSubject');
	}

	public function merits() {
		return $this->hasMany('Merit');
	}		



}