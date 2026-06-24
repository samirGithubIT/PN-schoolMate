<?php

class Designation extends Eloquent {



	protected $connection = 'school';
	protected $table = 'designations';
	public $timestamps = false;
	protected $fillable = ['name', 'designationcategory_id'];



	//Create Designation Rules and Validation
	public static $rules = ['name' => 'required',
							'designationcategory_id' => 'required|integer'];

	public static function validate($data) {

		return Validator::make($data, self::$rules);

	}



	//Eloquent Relationship
	public function designationcategory() {
		return $this->belongsTo('DesignationCategory');
	}



}