<?php

class ResultPerticalConvert extends Eloquent {

	protected $connection = 'school';
	protected $table = 'result_particle_converts';
	public $timestamps = false;
	protected $fillable = ['academicinfo_id', 'subject_id', 'configmark_id', 'exam_id', 'xmparticle_id', 'xmpartical_mark', 'partical_convertion_rate', 'partical_convertion_mark', 'partical_accumulate_mark','total_mark', 'pass_mark','is_absent', 'is_passed'];

	// Create ResultPerticalConvert Rules & Validation
	public static $rules = ['academicinfo_id'	=> 'required|integer',
												'subject_id'	=> 'required|integer',
												'configmark_id'		=> 'required|integer',
												'exam_id'		=> 'required|integer',
												'xmparticle_id'		=> 'required|integer',
												'xmpartical_mark'		=> 'required|integer',
												'partical_convertion_rate'		=> 'required|integer',
												'partical_convertion_mark'	=> 'required|integer',
												'partical_accumulate_mark' => 'required|integer'];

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

	public function xmparticle() {
		return $this->belongsTo('Xmparticle');
	}

}