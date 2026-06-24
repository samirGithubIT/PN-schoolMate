<?php

class ResultMerit extends Eloquent {

	protected $connection = 'school';
	protected $table = 'result_merits';
	public $timestamps = false;
	protected $fillable = ['academic_year', 'classe_id', 'department_id', 'section_id', 'exam_id',  'total_student', 'pass', 'fail'];

	// Create Academic Info Rules & Validation
	public static $rules = ['academic_year'	=> 'required|integer',
							'classe_id'		=> 'required|integer',
							'department_id'	=> 'required|integer',
							'section_id'	=> 'required|integer',							
							'exam_id'	=> 'required|integer',
							'total_student'	=> 'required|integer',
							'pass'			=> 'required|integer',
							'fail'		=> 'required|integer'];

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

	public function section() {
		return $this->belongsTo('Section');
	}

	public function exam() {
		return $this->belongsTo('Exam');
	}

}