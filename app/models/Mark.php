<?php

class Mark extends Eloquent {

	protected $connection = 'school';
	protected $table = 'marks';
	public $timestamps = false;
	protected $fillable = ['academicinfo_id', 'configmark_id', 'xmparticle_id', 'mark', 'converted_mark'];

	// Create Mark Rules & Validation
	public static $rules = ['academicinfo_id'	=> 'required|integer',
				'configmark_id'		=> 'required|integer',
				'xmparticle_id'		=> 'required|integer',
				'mark'			=> 'required|numeric',
				'converted_mark'	=> 'required|integer'];	

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');		

		return Validator::make($data, self::$rules);

	}

	// Eloquent Relationship
	public function academicinfo() {
		return $this->belongsTo('AcademicInfo');
	}	

	public function configmark() {
		return $this->belongsTo('ConfigMark');
	}		

	public function xmparticle() {
		return $this->belongsTo('Xmparticle');
	}

}