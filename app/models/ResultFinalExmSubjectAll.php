<?php

class ResultFinalExmSubjectAll extends Eloquent {

	protected $connection = 'school';
	protected $table = 'result_final_exm_sub_alls';
	public $timestamps = false;
	protected $fillable = ['academicinfo_id', 'academic_year','exam_id', 'subject_id', 'parent_subject_id', 'total_obtain_mark', 'total_converted_mark', 'total_exam_mark','average_mark','average_accumulate_mark', 'is_countable','is_forth_subject', 'gpa', 'grade', 'accumulate_gpa', 'accumulate_grade'];

	// Create ResultFinalExmSubjectAll Rules & Validation
	public static $rules = ['academicinfo_id' => 'required|integer',
												'academic_year' => 'required|integer',
												'subject_id' => 'required|integer',
												'parent_subject_id' => 'required|integer'];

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

	public function parentsubject() {
		return $this->belongsTo('ParentSubject');
	}

}