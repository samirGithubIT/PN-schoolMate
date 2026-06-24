<?php

class ConfigMerit extends Eloquent {



	protected $connection = 'school';
	protected $table = 'config_merits';
	protected $fillable = ['academic_year', 'classe_id', 'department_id', 'section_id', 'exam_id'];


	//Create ConfigMerit Rules & Validation
	public static $rules = ['academic_year'		=> 'required|integer|min:2000',
							'classe_id'			=> 'required|integer|exists:classes,id',
							'department_id'		=> 'required|integer|exists:departments,id',
							'section_id'		=> 'required|integer|exists:sections,id',
							'exam_id'			=> 'required|integer'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}	



	//Create Custom Merit Rules & Validation
	public static $custom_merit_rules = ['academic_year'		=> 'required|integer|min:2000',
										 'classe_id'			=> 'required|integer|exists:classes,id',
										 'department_id'		=> 'required|integer|exists:departments,id',
										 'section_id'			=> 'integer|exists:sections,id',
										 'exam_id'				=> 'required|integer'];


	public static function customMeritValidate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$custom_merit_rules);

	}

	//Eloquent Relationship
	public function classe() {
		return $this->belongsTo('Classe');
	}

	public function department() {
		return $this->belongsTo('Department');
	}

	public function section() {
		return $this->belongsTo('Section');
	}

	public function exam() {
		return $this->belongsTo('Exam');
	}

	public function merits() {
		return $this->hasMany('Merit');
	}

							

}