<?php

class ClasseExam extends Eloquent {



	protected $connection = 'school';
	protected $table = 'classe_exam';
	public $timestamps = false;
	protected $fillable = ['classe_id', 'exam_id'];



	//Create ClasseExam Rules & Validation
	public static $rules = ['classe_id'	=> 'required|integer',
							'exam_id'	=> 'required|integer'];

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