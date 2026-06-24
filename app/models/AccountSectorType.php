<?php

class AccountSectorType extends Eloquent {

	protected $connection = 'school';
	protected $table = 'account_sector_types';
	public $timestamps = false;
	protected $fillable = ['name'];


	//Create Notice Rules & Validation
	public static $rules = [
                            'name'	=> 'required',
							];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

    }
    public static function all_account_sector_type(){
		$types = Self::all();
        $options = array('' => '--Please Select--');
        foreach($types as $type)
        {
            $options[$type->id] = $type->name;
        }
        return $options;
	}

	//Eloquent Relationship


}