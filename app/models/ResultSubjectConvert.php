<?php

class ResultSubjectConvert extends Eloquent {

	protected $connection = 'school';
	protected $table = 'result_subject_converts';
	public $timestamps = false;
	protected $fillable = ['academicinfo_id', 'subject_id', 'exam_id', 'configmark_id', 'subject_mark', 'subject_convertion_rate', 'subject_convert_mark', 'isforthsubject', 'iscountable', 'pass_mark', 'subject_accumulate_mark'];

	// Create ResultSubjectConvert Rules & Validation
	public static $rules = ['academicinfo_id'	=> 'required|integer',
												'subject_id' => 'required|integer',
												'exam_id' => 'required|integer',
												'configmark_id' => 'required|integer'];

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