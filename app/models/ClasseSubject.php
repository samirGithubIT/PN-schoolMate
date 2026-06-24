<?php

class ClasseSubject extends Eloquent {

	protected $connection = 'school';
	protected $table = 'classe_subject';
	public $timestamps = false;
	protected $fillable = ['classe_id', 'department_id', 'subject_id'];


	//Create ClasseSubject Rules & Validation
	public static $rules = ['classe_id'		=> 'required|integer',
							'department_id'	=> 'required|integer',
							'subject_id'	=> 'required|integer'];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}

	//ELoquent Relationship
	public function classe() {
		return $this->belongsTo('Classe');
	}

	public function department() {
		return $this->belongsTo('Department');
	}

	public function subject() {
		return $this->belongsTo('Subject');
	}

}

?>