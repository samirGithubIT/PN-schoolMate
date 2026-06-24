<?php

class ConfigExamSubject extends Eloquent {

	protected $connection = 'school';
	protected $table = 'config_exam_subjects';
	public $timestamps = false;
	protected $fillable = ['classe_id', 'department_id', 'subject_id', 'total', 'pass', 'subject_convert',];

	// Create ConfigExamSubject Rules & Validation
	public static $rules = ['classe_id'	=> 'required|integer',
				'department_id'	=> 'required|integer',
				'subject_id'	=> 'required|integer',
				'total'		=> 'required|integer',
				'pass'		=> 'required|integer',
				'subject_convert'	=> 'required|integer'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);
	}	


	// Eloquent Relationship
	public function classe() {
		return $this->belongsTo('Classe');
	}

	public function department() {
		return $this->belongsTo('Department');
	}

	public function subject() {
		return $this->belongsTo('Subject');
	}

}