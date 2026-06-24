<?php

class PaperSubject extends Eloquent {



	protected $connection = 'school';
	protected $table = 'paper_subjects';
	public $timestamps = false;
	protected $fillable = ['parentsubject_id', 'subject_id'];



	//Create Paper Subject Rules & Validation
	public static $rules = ['parentsubject_id'	=> 'required|integer',
							'subject_id'		=> 'required|integer'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}	



	//Eloquent Relationship
	public function parentsubject() {
		return $this->belongsTo('ParentSubject');
	}	

	public function subject() {
		return $this->belongsTo('Subject');
	}				
	


}