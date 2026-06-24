<?php

class Video extends Eloquent {

	protected $connection = 'school';
	protected $table = 'videos';
	public $timestamps = false;
	protected $fillable = ['academic_year', 'classe_id', 'department_id', 'section_id', 'shift_id', 'video_title', 'video_description','link','attachments', 'status'];


	//Create Notice Rules & Validation
	public static $rules = ['academic_year'	=> 'required|integer',
							'classe_id'	=> 'required|integer',
							'department_id'	=> 'required|integer',
							'section_id'	=> 'required|integer',
							'shift_id'	=> 'required|integer',
							'video_title'	=> 'required',
							'video_description'	=> 'required',
							'attachments'	=> 'mimes:mp4,mov,ogg,qt|max:307200',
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