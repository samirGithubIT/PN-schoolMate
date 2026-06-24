<?php

class AccountCategory extends Eloquent {

	protected $connection = 'school';
	protected $table = 'account_categories';
	public $timestamps = false;
	protected $fillable = ['parent_id','name'];


	//Create Notice Rules & Validation
	public static $rules = [
                            'parent_id'	=> 'required',
                            'name'	=> 'required'
						
							];

	public static function validate($data) {

		$verifier = App::make('validation.presence');
		$verifier->setConnection('school');

		return Validator::make($data, self::$rules);

	}

	public static function all_category(){
		$categories = Self::all();
        $options = array('' => '--Please Select--');
        foreach($categories as $category)
        {
            $options[$category->id] = $category->name;
        }
        return $options;
	}

	//Eloquent Relationship


}