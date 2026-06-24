<?php

class ResultFinalExamSubject extends Eloquent {

	protected $connection = 'school';
	protected $table = 'result_final_exm_subjects';
	public $timestamps = false;
	protected $fillable = ['academicinfo_id', 'academic_year', 'subject_id', 'parent_subject_id', 'exam_id', 'subject_total_mark', 'total_exam_mark','average_percentage','is_countable', 'is_forth_subject',' 	total_exam_subject_mark','total_subject_accumulate_mark'];

	// Create ResultFinalExamSubject Rules & Validation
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

	public function subject() {
		return $this->belongsTo('Subject');
	}

	public function parentsubject() {
		return $this->belongsTo('ParentSubject');
	}

	public function exam() {
		return $this->belongsTo('Exam');
	}

}