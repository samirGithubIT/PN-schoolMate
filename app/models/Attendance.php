<?php

class Attendance extends Eloquent {

	protected $connection = 'school';
	protected $table = 'attendances';
	public $timestamps = false;
	protected $fillable = ['academic_year', 'student_id', 'class_roll', 'classe_id', 'department_id', 'section_id', 'shift_id', 'biometrics_id', 'mobileno', 'student_name', 'entry_month', 'entry_date', 'is_present', 'present_time', 'out_time', 'attendance_date', 'sms_status', 'sms_body', 'created_date'];


	// Create Attendance Rules & Validation
	public static $rules = ['academic_year'	=> 'required|integer',
													'student_id'	=> 'required|integer|exists:students,id',
													'class_roll'	=> 'required|integer',
													'classe_id'		=> 'required|integer',
													'department_id'	=> 'required|integer',
													'section_id'	=> 'required|integer',
													'shift_id'		=> 'required|integer',							
													'entry_month'		=> 'date',
													'entry_date'	=>	'date',
													'is_present'	=>	'required|integer',
													'present_time'	=>	'required',
													'attendance_date'	=>	'required|date',
													'sms_status'	=>	'required|integer',
													'sms_body'	=>	'required',
													'created_date'	=>	'required|date'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);
	}	


	public static function sectionPerValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$section_pr_rules);

	}

	// Insert CSV Rules & Validation
	public static $csv_rules = ['academic_year'	=> 'required|integer',
															'classe_id'			=> 'required|integer|exists:classes,id',
															'csv_file'			=> 'required|mimes:csv,txt'];

	public static function csvValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$csv_rules);
	}

	// Eloquent Relationship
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