<?php

class PublishResult extends Eloquent {



	protected $connection = 'school';
	protected $table = 'publish_results';
	protected $fillable = ['academic_year', 'classe_id', 'exam_id', 'publish_date', 'close_date'];



	//Create PublishResult Rules & Validation
	public static $rules = ['academic_year'		=> 'required|integer',
							'classe_id'			=> 'required|integer|exists:classes,id',
							'exam_id'			=> 'required|integer',
							'publish_date'		=> 'required|date',
							'close_date'		=> 'required|date'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}	



	//Eloquent Relationship
	public function classe() {
		return $this->belongsTo('Classe');		
	}	

	public function exam() {
		return $this->belongsTo('Exam');
	}				



}