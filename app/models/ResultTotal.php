<?php

class ResultTotal extends Eloquent {

	protected $connection = 'school';
	protected $table = 'result_totals';
	public $timestamps = false;
	protected $fillable = ['result_merit_id','academicinfo_id', 'exam_id', 'total_mark', 'gpa', 'grade','accumulate_gpa','accumulate_grade', 'total_class', 'total_present', 'remark_lists', 'status'];

	// Create ResultTotal Rules & Validation
	public static $rules = ['academicinfo_id' => 'required|integer',
												'exam_id' => 'required|integer'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);
	}

	// Eloquent Relationship
	public function academicinfo() {
		return $this->belongsTo('AcademicInfo');
	}

	public function exam() {
		return $this->belongsTo('Exam');
	}

}