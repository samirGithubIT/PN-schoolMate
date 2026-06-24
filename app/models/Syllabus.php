<?php

class Syllabus extends Eloquent {

	protected $connection = 'school';
	protected $table = 'syllabuses';
	public $timestamps = false;
	protected $fillable = ['academic_year', 'classe_id', 'department_id', 'section_id', 'shift_id', 'syllabus_title', 'syllabus_description', 'attachments', 'status', 'start_date', 'end_date'];


	//Create Notice Rules & Validation
	public static $rules = ['academic_year'	=> 'required|integer',
							'classe_id'	=> 'required|integer',
							'department_id'	=> 'required|integer',
							'section_id'	=> 'required|integer',
							'shift_id'	=> 'required|integer',
							'syllabus_title'	=> 'required',
							'syllabus_description'	=> 'required',
							'attachments'	=> 'required|mimes:doc,pdf,docx,zip,jpeg,png,jpg|max:10000',
							'status'		=> 'boolean',
							'start_date'	=> 'required|date',
							'end_date'	=> 'required|date'];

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