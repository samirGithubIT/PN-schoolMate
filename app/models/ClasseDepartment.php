<?php

class ClasseDepartment extends Eloquent {



	protected $connection = 'school';
	protected $table = 'classe_department';
	public $timestamps = false;
	protected $fillable = ['classe_id','department_id'];



	//Create ClasseDepartment Rules & Validation
	public static $rules = ['classe_id'		=> 'required|integer',
							'department_id'	=> 'required|integer'];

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



}