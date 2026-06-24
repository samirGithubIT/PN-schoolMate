<?php

class ConfigMark extends Eloquent {



	protected $connection = 'school';
	protected $table = 'config_marks';
	public $timestamps = false;
	protected $fillable = ['academic_year', 'classe_id', 'department_id', 'section_id', 'exam_id', 'subject_id'];



	//Create ConfigMark Rules & Validation
	public static $rules = ['academic_year' => 'required|integer',
							'classe_id'		=> 'required|integer',
							'department_id'	=> 'required|integer',
							'section_id'	=> 'required|integer',
							'exam_id'		=> 'required|integer',
							'subject_id'	=> 'required|integer'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}	



	//Create Tabulation Form Rules & Validation
	public static $tabulation_rules = ['academic_year' 	=> 'required|integer',
									   'classe_id'		=> 'required|integer|exists:classes,id',
									   'department_id'	=> 'required|integer|exists:departments,id',
									   'section_id'		=> 'integer|exists:sections,id',
									   'exam_id'		=> 'required|integer|exists:exams,id',
									   'type'			=> 'required|integer|in:1,3,5'];	

	public static function tabulationValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$tabulation_rules);

	}		



	//Create Transcript Form Rules & Validation
	public static $transcript_rules = ['academic_year' 	=> 'required|integer',
									   'classe_id'		=> 'required|integer|exists:classes,id',
									   'department_id'	=> 'required|integer|exists:departments,id',
									   'section_id'		=> 'required|integer|exists:sections,id',
									   'exam_id'		=> 'required|integer',
									   'roll'			=> 'required|integer'];	

	public static function transcriptValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$transcript_rules);

	}		



	//Transcript Generate Rules & Validation
	public static $generate_rules = ['academic_year' 	=> 'required|integer',
								     'classe_id'		=> 'required|integer|exists:classes,id',
								     'department_id'	=> 'required|integer|exists:departments,id',
								     'section_id'		=> 'integer|exists:sections,id',
									 'exam_id'			=> 'required|integer'];	

	public static function transcriptGenerateValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$generate_rules);

	}					   				



	//Eloquent Relationship
	public function classe() {
		return $this->belongsTo('Classe');
	}

	public function department() {
		return $this->belongsTo('Department');
	}

	public function section() {
		return $this->belongsTo('Section');
	}

	public function exam() {
		return $this->belongsTo('Exam');
	}

	public function subject() {
		return $this->belongsTo('Subject');
	}

	public function marks() {
		return $this->hasMany('Mark');
	}



}