<?php

class AccountSector extends Eloquent {

	protected $connection = 'school';
	protected $table = 'account_sectors';
	public $timestamps = false;
	protected $fillable = ['name','category_id','type_id'];


	//Create Notice Rules & Validation
	public static $rules = [
                            'name'	=> 'required',
                            'category_id'	=> 'required',
                            'type_id'	=> 'required'
						
							];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}

	//Eloquent Relationship
	public function category() {
		return $this->belongsTo('AccountCategory','category_id');
	}
	public function type() {
		return $this->belongsTo('AccountSectorType','type_id');
	}


}