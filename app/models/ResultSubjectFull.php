<?php

class ResultSubjectFull extends Eloquent {

	protected $connection = 'school';
	protected $table = 'result_subject_fulls';
	public $timestamps = false;
	protected $fillable = ['academicinfo_id', 'subject_id', 'exam_id', 'configmark_id', 'iscalculated_subject','isforthsubject', 'subject_mark', 'accumulate_mark', 'gpa', 'grade', 'accumulate_gpa'];

	// Create result_subject_fulls Rules & Validation
	public static $rules = ['academicinfo_id'	=> 'required|integer',
												'subject_id'	=> 'required|integer',
												'exam_id'	=> 'required|integer',
												'configmark_id'	=> 'required|integer',
												'total_subject_mark'	=> 'required|integer'];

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

	public function configmark() {
		return $this->belongsTo('ConfigMark');
	}

	public function exam() {
		return $this->belongsTo('Exam');
	}

}