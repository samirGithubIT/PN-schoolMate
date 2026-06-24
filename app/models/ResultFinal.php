<?php

class ResultFinal extends Eloquent {

	protected $connection = 'school';
	protected $table = 'result_finals';
	public $timestamps = false;
	protected $fillable = ['result_merit_id','academicinfo_id', 'academic_year','exam_id', 'total_mark', 'gpa', 'grade', 'accumulate_gpa', 'accumulate_grade','total_class', 'total_present', 'remark_lists', 'status'];

	// Create ResultFinal Rules & Validation
	public static $rules = ['academicinfo_id' => 'required|integer',
												'academic_year' => 'required|integer',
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

}