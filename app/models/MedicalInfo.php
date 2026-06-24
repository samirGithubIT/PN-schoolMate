<?php

class MedicalInfo extends Eloquent {



	protected $connection = 'school';
	protected $table = 'medical_infos';
	public $timestamps = false;
	protected $fillable = ['student_id', 'height', 'weight', 'eye_color', 'blood_group', 'special_disease'];



	//Create Medical Info Rules & Validation
	public static $rules = ['student_id'		=> 'required|integer|exists:students,id',
							'height'			=> 'required',
							'weight'			=> 'required',
							'eye_color'			=> 'required',
							'blood_group'		=> 'required',
							'special_disease'	=> 'required'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}	



	//Eloquent Relationship
	public function student() {
		return $this->belongsTo('Student');
	}					



}