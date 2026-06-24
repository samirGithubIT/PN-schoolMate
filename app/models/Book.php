<?php

class Book extends Eloquent {

	protected $connection = 'school';
	protected $table = 'books';
	public $timestamps = false;
	protected $fillable = ['academic_year', 'classe_id', 'department_id', 'section_id', 'shift_id', 'book_title', 'book_description', 'attachments', 'status'];


	//Create Notice Rules & Validation
	public static $rules = ['academic_year'	=> 'required|integer',
							'classe_id'	=> 'required|integer',
							'department_id'	=> 'required|integer',
							'section_id'	=> 'required|integer',
							'shift_id'	=> 'required|integer',
							'book_title'	=> 'required',
							'book_description'	=> 'required',
							'attachments'	=> 'required|mimes:doc,pdf,docx,zip,jpeg,png,jpg|max:30720',
							'status'		=> 'boolean'
							];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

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

	public function shift() {
		return $this->belongsTo('Shift');
	}

}