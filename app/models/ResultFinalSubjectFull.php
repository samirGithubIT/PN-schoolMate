<?php

class ResultFinalSubjectFull extends Eloquent {

	protected $connection = 'school';
	protected $table = 'result_final_subjects_fulls';
	public $timestamps = false;
	protected $fillable = ['academicinfo_id', 'academic_year', 'subject_id', 'exam_id', 'total_obtain_mark', 'total_converted_mark', 'total_exam_mark', 'average_mark', 'average_accumulate_mark', 'is_countable','isforthsubject', 'gpa', 'grade', 'accumulate_gpa', 'accumulate_grade'];

	// Create ResultFinalSubjectAll Rules & Validation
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

	public function subject() {
		return $this->belongsTo('Subject');
	}

	public function exam() {
		return $this->belongsTo('Exam');
	}

}