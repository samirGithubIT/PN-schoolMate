<?php

class ClasseShift extends Eloquent {



	protected $connection = 'school';
	protected $table = 'classe_shift';
	public $timestamps = false;
	protected $fillable = ['classe_id', 'department_id', 'shift_id'];



	//Create ClasseShift Rules & Validation
	public static $rules = ['classe_id'		=> 'required|integer',
							'department_id'	=> 'required|integer',
							'shift_id'		=> 'required|integer'];

	public static function validate($data) {

		return Validator::make($data, self::$rules);

	}	



	//Eloquent Relationship
	public function classe() {
		return $this->belongsTo('Classe');
	}

	public function department() {
		return $this->belongsTo('Department');
	}

	public function shift() {
		return $this->belongsTo('Shift');
	}



}